<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerRepository;
use App\Repositories\TokenRepository;
use App\Repositories\UserRepository;
use App\Security\AuditLogger;
use App\Security\Authenticator;
use App\Security\RateLimiter;
use App\Services\AuthService;
use App\Services\Mailer;
use App\Services\SessionService;
use App\Services\TwoFactorService;
use App\Validation\Validator;

/**
 * Authentication: sign in, sign up, email verification, password reset and
 * the two-factor challenge. All credential handling is server-side; the
 * browser never decides whether a login succeeded.
 */
final class AuthController extends Controller
{
    /* ---------------------------------------------------------------- Login */

    public function showLogin(Request $request): Response
    {
        return $this->guestView('auth/login', [
            'pageTitle' => 'Sign in',
            'authSplit' => true,
            'next'      => $this->safeNext($request->string('next')),
        ]);
    }

    public function login(Request $request): Response
    {
        $email    = strtolower(trim($request->string('email')));
        $password = $request->string('password');
        $remember = $request->bool('remember');
        $next     = $this->safeNext($request->string('next'));

        // Throttle by IP + email to slow brute force / credential stuffing.
        if (!RateLimiter::attempt('login:' . $request->ip(), 12, 900)
            || !RateLimiter::attempt('login-email:' . $email, 8, 900)) {
            AuditLogger::log('login.throttled', ['email' => $email]);
            flash('error', 'Too many sign-in attempts. Please wait a few minutes and try again.');
            return $this->redirect('/login');
        }

        $v = Validator::make(['email' => $email, 'password' => $password], [
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        if ($v->fails()) {
            flash('error', 'Please enter your email address and password.');
            return $this->withErrors($v->errors(), ['email' => $email], '/login');
        }

        $users = new UserRepository();
        $existing = $users->findByEmail($email);
        if ($existing && $users->isLocked($existing)) {
            flash('error', 'This account is temporarily locked after too many failed attempts. Try again later or reset your password.');
            return $this->redirect('/login');
        }

        $auth   = new Authenticator($users);
        $result = $auth->verifyCredentials($email, $password);

        if (!$result['ok']) {
            $users->recordFailedLogin($email, $request->ip(), $result['reason'] ?? 'invalid');
            AuditLogger::log('login.failed', ['email' => $email, 'reason' => $result['reason'] ?? 'invalid']);
            flash('error', 'Those sign-in details do not match our records.');
            return $this->withErrors([], ['email' => $email], '/login');
        }

        $user = $result['user'];

        // If 2FA is enabled, hold the identity pending a TOTP challenge.
        if (!empty($user['two_factor_enabled_at'])) {
            SessionService::regenerate();
            $_SESSION['_2fa_user_id'] = (int) $user['id'];
            $_SESSION['_2fa_at']      = time();
            $_SESSION['_2fa_next']    = $next;
            $_SESSION['_2fa_remember'] = $remember;
            return $this->redirect('/two-factor');
        }

        $auth->login($user, $remember, ['ip' => $request->ip(), 'ua' => $request->userAgent()]);
        AuditLogger::log('login.succeeded', ['user_id' => (int) $user['id']]);
        RateLimiter::clear('login:' . $request->ip());

        if (empty($user['email_verified_at'])) {
            return $this->redirect('/verify-email');
        }
        return $this->redirect($next);
    }

    public function showTwoFactor(Request $request): Response
    {
        if (empty($_SESSION['_2fa_user_id'])) {
            return $this->redirect('/login');
        }
        return $this->guestView('auth/two-factor', [
            'pageTitle' => 'Two-factor authentication',
            'authSplit' => false,
        ]);
    }

    public function verifyTwoFactor(Request $request): Response
    {
        $pendingId = (int) ($_SESSION['_2fa_user_id'] ?? 0);
        if ($pendingId <= 0) {
            return $this->redirect('/login');
        }
        if (time() - (int) ($_SESSION['_2fa_at'] ?? 0) > 600) {
            $this->clearPending2fa();
            flash('error', 'Your verification window expired. Please sign in again.');
            return $this->redirect('/login');
        }

        if (!RateLimiter::attempt('2fa:' . $pendingId, 10, 900)) {
            flash('error', 'Too many attempts. Please wait and try again.');
            return $this->redirect('/two-factor');
        }

        $code = preg_replace('/\s+/', '', $request->string('code')) ?? '';
        if ($code === '') {
            $code = implode('', $request->csv('digits'));
        }

        $twoFactor = new TwoFactorService();
        if (!$twoFactor->verify($pendingId, $code)) {
            AuditLogger::log('2fa.failed', ['user_id' => $pendingId]);
            flash('error', 'That code is not valid. Check your authenticator app and try again.');
            return $this->redirect('/two-factor');
        }

        $users = new UserRepository();
        $user  = $users->findById($pendingId);
        if (!$user) {
            $this->clearPending2fa();
            return $this->redirect('/login');
        }

        $next     = $this->safeNext((string) ($_SESSION['_2fa_next'] ?? '/dashboard'));
        $remember = (bool) ($_SESSION['_2fa_remember'] ?? false);
        $this->clearPending2fa();

        (new Authenticator($users))->login($user, $remember, ['ip' => $request->ip(), 'ua' => $request->userAgent()]);
        AuditLogger::log('login.succeeded', ['user_id' => (int) $user['id'], 'via' => '2fa']);

        if (empty($user['email_verified_at'])) {
            return $this->redirect('/verify-email');
        }
        return $this->redirect($next);
    }

    /* ------------------------------------------------------------- Register */

    public function showRegister(Request $request): Response
    {
        $service = $request->string('service');
        return $this->guestView('auth/register', [
            'pageTitle'      => 'Create your account',
            'authSplit'      => true,
            'presetService'  => preg_replace('/[^a-z0-9\-]/', '', strtolower($service)) ?? '',
        ]);
    }

    public function register(Request $request): Response
    {
        if (!RateLimiter::attempt('register:' . $request->ip(), 6, 3600)) {
            flash('error', 'Too many accounts created from this device. Please try again later.');
            return $this->redirect('/register');
        }

        $data = [
            'first_name' => $request->string('first_name'),
            'last_name'  => $request->string('last_name'),
            'email'      => strtolower(trim($request->string('email'))),
            'phone'      => $request->string('phone'),
            'company'    => $request->string('company'),
            'password'   => $request->string('password'),
            'password_confirmation' => $request->string('password_confirmation'),
            'terms'      => $request->bool('terms'),
            'privacy'    => $request->bool('privacy'),
        ];

        $v = Validator::make($data, [
            'first_name' => 'required|max:100',
            'last_name'  => 'required|max:100',
            'email'      => 'required|email|max:190',
            'phone'      => 'required|phone',
            'password'   => 'required|password|confirmed',
        ]);
        $errors = $v->errors();

        if (!$data['terms']) {
            $errors['terms'] = 'Please agree to the Terms of Service.';
        }
        if (!$data['privacy']) {
            $errors['privacy'] = 'Please agree to the Privacy Policy.';
        }

        $users = new UserRepository();
        if ($users->emailExists($data['email'])) {
            $errors['email'] = 'An account with this email already exists. Try signing in instead.';
        }

        if ($errors !== []) {
            return $this->withErrors($errors, [
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'      => $data['email'],
                'phone'      => $data['phone'],
                'company'    => $data['company'],
            ], '/register');
        }

        $created = $users->create([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'password'   => $data['password'],
        ]);
        $userId = (int) $created['id'];

        $profiles = new CustomerRepository();
        $profiles->ensureForUser($userId);
        if ($data['company'] !== '') {
            $profiles->updateProfile($userId, ['company_name' => $data['company']]);
        }

        // Verification email (token stored hashed; plaintext only in the link).
        $this->sendVerificationEmail($userId, $data['email'], $data['first_name']);

        AuditLogger::log('account.created', ['user_id' => $userId, 'email' => $data['email']]);

        // Sign them in so they land on the verification notice (still unverified).
        $user = $users->findById($userId);
        if ($user) {
            (new Authenticator($users))->login($user, false, ['ip' => $request->ip(), 'ua' => $request->userAgent()]);
        }

        flash('status', 'Account created. We sent a verification link to ' . $data['email'] . '.');
        return $this->redirect('/verify-email');
    }

    /* ------------------------------------------------- Email verification */

    public function showVerifyNotice(Request $request): Response
    {
        $user = AuthService::user();
        if ($user && !empty($user['email_verified_at'])) {
            return $this->redirect('/dashboard');
        }

        return $this->guestView('auth/verify-notice', [
            'pageTitle' => 'Verify your email',
            'authSplit' => false,
            'email'     => $user['email'] ?? '',
            'firstName' => $user['first_name'] ?? '',
        ]);
    }

    public function resendVerification(Request $request): Response
    {
        $user = AuthService::user();
        if (!$user) {
            return $this->redirect('/login');
        }
        if (!empty($user['email_verified_at'])) {
            return $this->redirect('/dashboard');
        }

        if (!RateLimiter::attempt('verify-resend:' . (int) $user['id'], 3, 900)) {
            flash('error', 'Please wait a few minutes before requesting another email.');
            return $this->redirect('/verify-email');
        }

        $this->sendVerificationEmail((int) $user['id'], (string) $user['email'], (string) $user['first_name']);
        AuditLogger::log('email.verification_resent', ['user_id' => (int) $user['id']]);
        flash('status', 'A fresh verification link has been sent to ' . $user['email'] . '.');
        return $this->redirect('/verify-email');
    }

    public function confirmEmail(Request $request): Response
    {
        $token = $request->string('token');
        $tokens = new TokenRepository();
        $row = $token !== '' ? $tokens->findEmailVerification($token) : null;

        if (!$row) {
            flash('error', 'That verification link is invalid or has expired. Request a new one below.');
            return $this->redirect(AuthService::check() ? '/verify-email' : '/login');
        }

        $users = new UserRepository();
        $users->markEmailVerified((int) $row['user_id']);
        $tokens->consumeEmailVerification((int) $row['id']);
        AuditLogger::log('email.verified', ['user_id' => (int) $row['user_id']]);

        if (AuthService::check()) {
            AuthService::refresh();
            flash_toast('success', 'Your email is verified. Welcome to MCIT.');
            return $this->redirect('/dashboard');
        }

        flash('status', 'Your email has been verified. You can now sign in.');
        return $this->redirect('/login');
    }

    /* --------------------------------------------------- Password reset */

    public function showForgot(Request $request): Response
    {
        return $this->guestView('auth/forgot', [
            'pageTitle' => 'Reset your password',
            'authSplit' => true,
        ]);
    }

    public function sendReset(Request $request): Response
    {
        $email = strtolower(trim($request->string('email')));

        if (!RateLimiter::attempt('reset:' . $request->ip(), 6, 3600)) {
            flash('error', 'Too many reset requests. Please try again later.');
            return $this->redirect('/forgot-password');
        }

        // Always show the same response — never reveal whether the email exists.
        $generic = "If an account exists for this email, you'll receive a password reset link shortly.";

        $v = Validator::make(['email' => $email], ['email' => 'required|email']);
        if ($v->fails()) {
            flash('error', 'Please enter a valid email address.');
            return $this->redirect('/forgot-password');
        }

        $users = new UserRepository();
        $user  = $users->findByEmail($email);
        if ($user && ($user['status'] ?? 'active') === 'active') {
            $plain = bin2hex(random_bytes(32));
            (new TokenRepository())->createPasswordReset((int) $user['id'], $plain, $request->ip(), 3600);
            $link = absolute_url('/reset-password?token=' . $plain);
            Mailer::sendTemplate(
                (string) $user['email'],
                'Reset your MCIT Client Area password',
                'password-reset',
                ['firstName' => $user['first_name'] ?? 'there', 'link' => $link, 'expires' => '60 minutes']
            );
            AuditLogger::log('password.reset_requested', ['user_id' => (int) $user['id']]);
        }

        flash('status', $generic);
        return $this->redirect('/forgot-password');
    }

    public function showReset(Request $request): Response
    {
        $token = $request->string('token');
        $row = $token !== '' ? (new TokenRepository())->findPasswordReset($token) : null;
        if (!$row) {
            flash('error', 'That reset link is invalid or has expired. Please request a new one.');
            return $this->redirect('/forgot-password');
        }
        return $this->guestView('auth/reset', [
            'pageTitle' => 'Choose a new password',
            'authSplit' => true,
            'token'     => $token,
        ]);
    }

    public function resetPassword(Request $request): Response
    {
        $token = $request->string('token');
        $tokens = new TokenRepository();
        $row = $token !== '' ? $tokens->findPasswordReset($token) : null;
        if (!$row) {
            flash('error', 'That reset link is invalid or has expired. Please request a new one.');
            return $this->redirect('/forgot-password');
        }

        $data = [
            'password' => $request->string('password'),
            'password_confirmation' => $request->string('password_confirmation'),
        ];
        $v = Validator::make($data, ['password' => 'required|password|confirmed']);
        if ($v->fails()) {
            return $this->withErrors($v->errors(), [], '/reset-password?token=' . rawurlencode($token));
        }

        $userId = (int) $row['user_id'];
        $users  = new UserRepository();
        $users->setPassword($userId, $data['password']);
        $tokens->consumePasswordReset((int) $row['id']);

        // Any other outstanding reset tokens for this user are now void.
        (new \App\Repositories\SessionRepository())->revokeAllForUser($userId);

        AuditLogger::log('password.reset', ['user_id' => $userId]);
        SessionService::regenerate();

        flash('status', 'Your password has been changed. Please sign in with your new password.');
        return $this->redirect('/login');
    }

    /* ------------------------------------------------------------- Logout */

    public function logout(Request $request): Response
    {
        $userId = $this->userId();
        if ($userId > 0) {
            AuditLogger::log('logout', ['user_id' => $userId]);
        }
        (new Authenticator())->logout();
        flash('status', 'You have been signed out.');
        return $this->redirect('/login');
    }

    /* ------------------------------------------------------------ Helpers */

    private function sendVerificationEmail(int $userId, string $email, string $firstName): void
    {
        $plain = bin2hex(random_bytes(32));
        (new TokenRepository())->createEmailVerification($userId, $plain, 86400);
        $link = absolute_url('/verify-email/confirm?token=' . $plain);
        Mailer::sendTemplate($email, 'Verify your MCIT Client Area email', 'verify-email', [
            'firstName' => $firstName !== '' ? $firstName : 'there',
            'link'      => $link,
            'expires'   => '24 hours',
        ]);
    }

    private function clearPending2fa(): void
    {
        unset($_SESSION['_2fa_user_id'], $_SESSION['_2fa_at'], $_SESSION['_2fa_next'], $_SESSION['_2fa_remember']);
    }

    /** Only allow same-origin, internal post-login destinations. */
    private function safeNext(string $next): string
    {
        $next = trim($next);
        if ($next === '' || $next[0] !== '/' || str_starts_with($next, '//') || str_contains($next, '\\')) {
            return '/dashboard';
        }
        if (preg_match('#^/(login|register|logout|forgot-password|reset-password)#', $next)) {
            return '/dashboard';
        }
        return $next;
    }
}
