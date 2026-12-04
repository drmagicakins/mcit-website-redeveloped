<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\PreferenceRepository;
use App\Repositories\UserRepository;
use App\Security\AuditLogger;
use App\Services\AuthService;
use App\Services\SessionService;

/**
 * Account settings: language/timezone, notification preferences and the
 * (guarded) account deactivation request.
 */
final class SettingsController extends Controller
{
    /** Timezone choices shown to the customer (a safe subset). */
    private const TIMEZONES = [
        'Africa/Lagos', 'Africa/Accra', 'Africa/Nairobi', 'Africa/Johannesburg', 'Africa/Cairo',
        'Europe/London', 'Europe/Paris', 'America/New_York', 'America/Los_Angeles', 'Asia/Dubai', 'UTC',
    ];

    public function index(Request $request): Response
    {
        return $this->view('settings/index', [
            'pageTitle' => 'Account settings',
            'activeNav' => '/settings',
            'user'      => $this->user(),
            'timezones' => self::TIMEZONES,
            'locales'   => ['en' => 'English'],
        ]);
    }

    public function update(Request $request): Response
    {
        $userId    = $this->userId();
        $timezone  = $request->string('timezone', APP_TIMEZONE);
        $locale    = $request->string('locale', 'en');
        if (!in_array($timezone, self::TIMEZONES, true)) {
            $timezone = APP_TIMEZONE;
        }
        if (!in_array($locale, ['en'], true)) {
            $locale = 'en';
        }
        (new UserRepository())->updateProfileFields($userId, ['timezone' => $timezone, 'locale' => $locale]);
        AuthService::refresh();
        AuditLogger::log('settings.updated', ['user_id' => $userId]);

        flash_toast('success', 'Settings saved.');
        return $this->redirect('/settings');
    }

    public function notifications(Request $request): Response
    {
        return $this->view('settings/notifications', [
            'pageTitle'  => 'Notification preferences',
            'activeNav'  => '/settings/notifications',
            'prefs'      => (new PreferenceRepository())->forUser($this->userId()),
        ]);
    }

    public function updateNotifications(Request $request): Response
    {
        $keys = ['email_invoices', 'email_payments', 'email_projects', 'email_support', 'email_domain_renewals', 'email_hosting_renewals', 'email_security_alerts'];
        $fields = [];
        foreach ($keys as $k) {
            // Security alerts cannot be disabled.
            if ($k === 'email_security_alerts') {
                $fields[$k] = 1;
                continue;
            }
            $fields[$k] = $request->bool($k) ? 1 : 0;
        }
        (new PreferenceRepository())->updateForUser($this->userId(), $fields);
        AuditLogger::log('settings.notifications_updated', ['user_id' => $this->userId()]);

        flash_toast('success', 'Notification preferences saved.');
        return $this->redirect('/settings/notifications');
    }

    public function requestDeactivation(Request $request): Response
    {
        $userId = $this->userId();
        $user   = $this->user();

        if ($request->string('confirm') !== 'DEACTIVATE') {
            flash('error', 'Please type DEACTIVATE to confirm.');
            return $this->redirect('/settings#danger');
        }
        if (!password_verify($request->string('password'), (string) ($user['password_hash'] ?? ''))) {
            flash('error', 'Your password is incorrect.');
            return $this->redirect('/settings#danger');
        }

        // Deactivation (soft) — financial records are retained, never deleted.
        (new UserRepository())->deactivate($userId);
        AuditLogger::log('account.deactivated', ['user_id' => $userId]);
        SessionService::destroy();

        flash('status', 'Your account has been deactivated. Contact MCIT support to restore access.');
        return $this->redirect('/login');
    }
}
