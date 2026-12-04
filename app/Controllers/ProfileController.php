<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CustomerRepository;
use App\Repositories\UserRepository;
use App\Security\AuditLogger;
use App\Services\AuthService;
use App\Services\FileUploadService;
use App\Services\SessionService;
use App\Validation\Validator;

/**
 * Profile: personal + company information, photo upload and password change.
 * Email changes are deliberately out of scope here (they require a
 * re-verification flow handled separately) to keep the surface small & safe.
 */
final class ProfileController extends Controller
{
    public function show(Request $request): Response
    {
        return $this->view('profile/index', [
            'pageTitle'   => 'My profile',
            'activeNav'   => '/profile',
            'user'        => $this->user(),
            'profile'     => $this->profile(),
        ]);
    }

    public function update(Request $request): Response
    {
        $userId = $this->userId();
        $data = [
            'first_name'      => $request->string('first_name'),
            'last_name'       => $request->string('last_name'),
            'phone'           => $request->string('phone'),
            'company_name'    => $request->string('company_name'),
            'company_website' => $request->string('company_website'),
            'business_address' => $request->string('business_address'),
            'industry'        => $request->string('industry'),
            'state'           => $request->string('state'),
            'city'            => $request->string('city'),
            'country'         => $request->string('country'),
        ];

        $v = Validator::make($data, [
            'first_name' => 'required|max:100',
            'last_name'  => 'required|max:100',
            'phone'      => 'phone',
            'company_website' => 'url',
        ]);
        if ($v->fails()) {
            return $this->withErrors($v->errors(), array_diff_key($data, ['phone' => 1]), '/profile');
        }

        (new UserRepository())->updateProfileFields($userId, [
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'phone'      => $data['phone'] !== '' ? $data['phone'] : null,
        ]);
        (new CustomerRepository())->updateProfile($userId, [
            'company_name'    => $data['company_name'] !== '' ? $data['company_name'] : null,
            'company_website' => $data['company_website'] !== '' ? $data['company_website'] : null,
            'business_address' => $data['business_address'] !== '' ? $data['business_address'] : null,
            'industry'        => $data['industry'] !== '' ? $data['industry'] : null,
            'state'           => $data['state'] !== '' ? $data['state'] : null,
            'city'            => $data['city'] !== '' ? $data['city'] : null,
            'country'         => $data['country'] !== '' ? $data['country'] : 'Nigeria',
        ]);
        AuthService::refresh();
        AuditLogger::log('profile.updated', ['user_id' => $userId]);

        flash_toast('success', 'Profile updated successfully.');
        return $this->redirect('/profile');
    }

    public function uploadPhoto(Request $request): Response
    {
        $userId = $this->userId();
        $file = $request->file('photo');
        if (!$file) {
            flash('error', 'Please choose an image to upload.');
            return $this->redirect('/profile');
        }
        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            flash('error', 'Please upload a JPG, PNG or WebP image.');
            return $this->redirect('/profile');
        }
        try {
            $meta = (new FileUploadService())->store($file, 'avatars');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            return $this->redirect('/profile');
        }

        // Remove the previous photo file if present.
        $profile = (new CustomerRepository())->forUser($userId);
        if ($profile && !empty($profile['photo_path'])) {
            FileUploadService::delete((string) $profile['photo_path']);
        }
        (new CustomerRepository())->setPhoto($userId, $meta['stored_name']);
        AuthService::refresh();
        AuditLogger::log('profile.photo_updated', ['user_id' => $userId]);

        flash_toast('success', 'Profile photo updated.');
        return $this->redirect('/profile');
    }

    /** Stream the authenticated user's own avatar (private storage). */
    public function photo(Request $request): Response
    {
        $profile = $this->profile();
        if (!$profile || empty($profile['photo_path'])) {
            return $this->redirect('/assets/images/favicon.svg');
        }
        $path = FileUploadService::absolutePath((string) $profile['photo_path']);
        if (!$path || !is_file($path)) {
            return $this->redirect('/assets/images/favicon.svg');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'image/jpeg';
        return (new Response(200, (string) file_get_contents($path)))
            ->header('Content-Type', $mime)
            ->header('Cache-Control', 'private, max-age=300')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    public function changePassword(Request $request): Response
    {
        $userId = $this->userId();
        $current = $request->string('current_password');
        $new     = $request->string('new_password');
        $confirm = $request->string('new_password_confirmation');

        $user = $this->user();
        if (!password_verify($current, (string) ($user['password_hash'] ?? ''))) {
            flash('error', 'Your current password is incorrect.');
            return $this->redirect('/profile#security');
        }

        $v = Validator::make(['new_password' => $new, 'new_password_confirmation' => $confirm], [
            'new_password' => 'required|password|confirmed',
        ]);
        if ($v->fails()) {
            return $this->withErrors($v->errors(), [], '/profile#security');
        }

        (new UserRepository())->setPassword($userId, $new);
        // Sign out every other device, but keep this session alive.
        (new \App\Repositories\SessionRepository())->revokeAllForUser($userId, \App\Security\AuthContext::sessionId());
        SessionService::regenerate();
        \App\Security\Csrf::rotate();
        AuditLogger::log('password.changed', ['user_id' => $userId]);

        flash_toast('success', 'Password changed. Other devices have been signed out.');
        return $this->redirect('/profile');
    }
}
