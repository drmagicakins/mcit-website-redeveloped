<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\SessionRepository;
use App\Repositories\UserRepository;
use App\Security\AuditLogger;
use App\Security\AuthContext;
use App\Services\TwoFactorService;

/**
 * Security centre: overview, active sessions (revoke one/all), login history
 * and two-factor authentication enrolment.
 */
final class SecurityController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $this->userId();
        $sessions = new SessionRepository();
        return $this->view('security/index', [
            'pageTitle'  => 'Security',
            'activeNav'  => '/settings/security',
            'twoFactor'  => AuthContext::hasTwoFactor(),
            'sessionCount' => $sessions->activeCount($userId),
            'lastLogin'  => $this->user()['last_login_at'] ?? null,
        ]);
    }

    public function sessions(Request $request): Response
    {
        $userId  = $this->userId();
        $current = AuthContext::sessionId() ?? 0;
        return $this->view('security/sessions', [
            'pageTitle' => 'Active sessions',
            'activeNav' => '/settings/security/sessions',
            'sessions'  => (new SessionRepository())->activeForUser($userId, $current),
        ]);
    }

    public function revokeSession(Request $request, array $params): Response
    {
        $userId = $this->userId();
        $id     = (int) ($params['id'] ?? 0);
        $row    = (new SessionRepository())->find($id);
        if (!$row || (int) $row['user_id'] !== $userId) {
            $this->abort(404, 'Session not found.');
        }
        if ($id === (AuthContext::sessionId() ?? 0)) {
            flash('error', 'Use "Logout this device" to end your current session.');
            return $this->redirect('/settings/security/sessions');
        }
        (new SessionRepository())->revoke($id);
        AuditLogger::log('session.revoked', ['user_id' => $userId, 'session_id' => $id]);
        flash_toast('success', 'That device has been signed out.');
        return $this->redirect('/settings/security/sessions');
    }

    public function revokeOthers(Request $request): Response
    {
        $userId  = $this->userId();
        $current = AuthContext::sessionId();
        (new SessionRepository())->revokeAllForUser($userId, $current);
        AuditLogger::log('session.revoked_all_others', ['user_id' => $userId]);
        flash_toast('success', 'All other devices have been signed out.');
        return $this->redirect('/settings/security/sessions');
    }

    public function history(Request $request): Response
    {
        $userId = $this->userId();
        return $this->view('security/history', [
            'pageTitle' => 'Login history',
            'activeNav' => '/settings/security',
            'history'   => (new UserRepository())->latestSuccessfulLogins($userId, 25),
        ]);
    }

    public function twoFactorSetup(Request $request): Response
    {
        $userId = $this->userId();
        $service = new TwoFactorService();

        if ($service->isEnabled($userId)) {
            return $this->view('security/two-factor', [
                'pageTitle' => 'Two-factor authentication',
                'activeNav' => '/settings/security',
                'enabled'   => true,
            ]);
        }

        // Persist a fresh secret + display the provisioning URI.
        $enrol = $service->beginEnrolment($userId, (string) ($this->user()['email'] ?? ''));
        return $this->view('security/two-factor', [
            'pageTitle' => 'Two-factor authentication',
            'activeNav' => '/settings/security',
            'enabled'   => false,
            'secret'    => $enrol['secret'],
            'uri'       => $enrol['uri'],
        ]);
    }

    public function enableTwoFactor(Request $request): Response
    {
        $userId  = $this->userId();
        $code    = $request->string('code');
        $service = new TwoFactorService();

        $result = $service->confirmEnrolment($userId, $code);
        if ($result === null) {
            flash('error', 'That code did not match. Please check your authenticator app and try again.');
            return $this->redirect('/settings/security/2fa');
        }

        AuthContext::set((new UserRepository())->findById($userId), AuthContext::profile(), AuthContext::sessionId());
        return $this->view('security/two-factor-enabled', [
            'pageTitle' => 'Two-factor enabled',
            'activeNav' => '/settings/security',
            'recoveryCodes' => $result['recovery_codes'],
        ]);
    }

    public function disableTwoFactor(Request $request): Response
    {
        $userId = $this->userId();
        $user   = $this->user();
        if (!password_verify($request->string('password'), (string) ($user['password_hash'] ?? ''))) {
            flash('error', 'Your password is incorrect.');
            return $this->redirect('/settings/security/2fa');
        }
        (new TwoFactorService())->disable($userId);
        AuthContext::set((new UserRepository())->findById($userId), AuthContext::profile(), AuthContext::sessionId());
        flash_toast('success', 'Two-factor authentication disabled.');
        return $this->redirect('/settings/security');
    }
}
