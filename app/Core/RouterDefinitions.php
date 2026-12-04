<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProfileController;
use App\Controllers\SettingsController;
use App\Controllers\SecurityController;
use App\Controllers\NotificationController;
use App\Controllers\ServiceController;
use App\Controllers\ProjectController;
use App\Controllers\BillingController;
use App\Controllers\InvoiceController;
use App\Controllers\PaymentController;
use App\Controllers\AssetController;
use App\Controllers\SupportController;
use App\Controllers\DocumentController;
use App\Controllers\SearchController;
use App\Controllers\LegalController;
use App\Controllers\WebhookController;
use App\Controllers\OnboardingController;

/**
 * Route table. Grouped by area, with middleware:
 *   guest     — redirect signed-in users away (login/register)
 *   auth      — require a signed-in session
 *   verified  — require an email-verified account
 *   csrf      — verify the CSRF token on state-changing requests
 *
 * Order of middleware matters: auth before verified, csrf on POSTs only.
 */
final class RouterDefinitions
{
    public static function register(Router $r): void
    {
        // ---------- Authentication (guest only) ----------
        $r->get('/login', [AuthController::class, 'showLogin'], ['guest']);
        $r->post('/login', [AuthController::class, 'login'], ['guest', 'csrf']);
        $r->get('/register', [AuthController::class, 'showRegister'], ['guest']);
        $r->post('/register', [AuthController::class, 'register'], ['guest', 'csrf']);
        $r->get('/forgot-password', [AuthController::class, 'showForgot'], ['guest']);
        $r->post('/forgot-password', [AuthController::class, 'sendReset'], ['guest', 'csrf']);
        $r->get('/reset-password', [AuthController::class, 'showReset']);
        $r->post('/reset-password', [AuthController::class, 'resetPassword'], ['csrf']);
        $r->get('/two-factor', [AuthController::class, 'showTwoFactor']);
        $r->post('/two-factor', [AuthController::class, 'verifyTwoFactor'], ['csrf']);

        // ---------- Verification notice (reachable signed-in, unverified) ----------
        $r->get('/verify-email', [AuthController::class, 'showVerifyNotice'], ['guest_or_verified']);
        $r->post('/verify-email/resend', [AuthController::class, 'resendVerification'], ['guest_or_verified', 'csrf']);
        $r->get('/verify-email/confirm', [AuthController::class, 'confirmEmail']);

        // ---------- Logout ----------
        $r->post('/logout', [AuthController::class, 'logout'], ['auth', 'csrf']);

        // ---------- Dashboard ----------
        $r->get('/', [DashboardController::class, 'redirectHome']);
        $r->get('/dashboard', [DashboardController::class, 'index'], ['auth', 'verified']);
        $r->get('/onboarding', [OnboardingController::class, 'index'], ['auth', 'verified']);
        $r->post('/onboarding/complete', [OnboardingController::class, 'complete'], ['auth', 'verified', 'csrf']);
        $r->post('/onboarding/tour-complete', [OnboardingController::class, 'tourComplete'], ['auth', 'verified', 'csrf']);
        $r->post('/onboarding/skip', [OnboardingController::class, 'skip'], ['auth', 'verified', 'csrf']);

        // ---------- Services ----------
        $r->get('/services', [ServiceController::class, 'index'], ['auth', 'verified']);
        $r->get('/services/request', [ServiceController::class, 'showRequest'], ['auth', 'verified']);
        $r->post('/services/request', [ServiceController::class, 'submitRequest'], ['auth', 'verified', 'csrf']);
        $r->get('/services/catalogue', [ServiceController::class, 'catalogue'], ['auth', 'verified']);
        $r->get('/services/{id}', [ServiceController::class, 'show'], ['auth', 'verified']);
        $r->get('/service-requests', [ServiceController::class, 'requests'], ['auth', 'verified']);
        $r->get('/service-requests/{id}', [ServiceController::class, 'requestDetail'], ['auth', 'verified']);
        $r->post('/service-requests/{id}/approve', [ServiceController::class, 'approveRequest'], ['auth', 'verified', 'csrf']);

        // ---------- Orders / checkout ----------
        $r->get('/checkout/{planId}', [BillingController::class, 'showCheckout'], ['auth', 'verified']);
        $r->post('/checkout/{planId}', [BillingController::class, 'placeOrder'], ['auth', 'verified', 'csrf']);
        $r->get('/orders/{id}', [BillingController::class, 'showOrder'], ['auth', 'verified']);

        // ---------- Projects ----------
        $r->get('/projects', [ProjectController::class, 'index'], ['auth', 'verified']);
        $r->get('/projects/{id}', [ProjectController::class, 'show'], ['auth', 'verified']);
        $r->post('/projects/{id}/messages', [ProjectController::class, 'sendMessage'], ['auth', 'verified', 'csrf']);
        $r->post('/projects/{id}/files', [ProjectController::class, 'uploadFile'], ['auth', 'verified', 'csrf']);
        $r->get('/projects/{id}/files/{fileId}/download', [ProjectController::class, 'downloadFile'], ['auth', 'verified']);

        // ---------- Billing ----------
        $r->get('/billing', [BillingController::class, 'index'], ['auth', 'verified']);
        $r->get('/invoices', [InvoiceController::class, 'index'], ['auth', 'verified']);
        $r->get('/invoices/{id}', [InvoiceController::class, 'show'], ['auth', 'verified']);
        $r->get('/invoices/{id}/pdf', [InvoiceController::class, 'pdf'], ['auth', 'verified']);
        $r->post('/invoices/{id}/pay', [PaymentController::class, 'startPayment'], ['auth', 'verified', 'csrf']);
        $r->get('/invoices/{id}/receipt', [InvoiceController::class, 'receipt'], ['auth', 'verified']);

        $r->get('/payments', [PaymentController::class, 'index'], ['auth', 'verified']);
        $r->get('/payments/{id}', [PaymentController::class, 'show'], ['auth', 'verified']);
        $r->get('/payments/callback', [PaymentController::class, 'callback'], ['auth', 'verified']);
        $r->get('/subscriptions', [BillingController::class, 'subscriptions'], ['auth', 'verified']);
        $r->get('/renewals', [BillingController::class, 'renewals'], ['auth', 'verified']);

        // ---------- Domains / hosting / email ----------
        $r->get('/domains', [AssetController::class, 'domains'], ['auth', 'verified']);
        $r->get('/domains/{id}', [AssetController::class, 'domainShow'], ['auth', 'verified']);
        $r->get('/hosting', [AssetController::class, 'hosting'], ['auth', 'verified']);
        $r->get('/hosting/{id}', [AssetController::class, 'hostingShow'], ['auth', 'verified']);
        $r->get('/email-services', [AssetController::class, 'email'], ['auth', 'verified']);
        $r->get('/email-services/{id}', [AssetController::class, 'emailShow'], ['auth', 'verified']);

        // ---------- Support ----------
        $r->get('/support', [SupportController::class, 'index'], ['auth', 'verified']);
        $r->get('/support/new', [SupportController::class, 'create'], ['auth', 'verified']);
        $r->post('/support', [SupportController::class, 'store'], ['auth', 'verified', 'csrf']);
        $r->get('/support/tickets/{id}', [SupportController::class, 'show'], ['auth', 'verified']);
        $r->post('/support/tickets/{id}/reply', [SupportController::class, 'reply'], ['auth', 'verified', 'csrf']);
        $r->post('/support/tickets/{id}/status', [SupportController::class, 'changeStatus'], ['auth', 'verified', 'csrf']);
        $r->get('/support/tickets/{id}/attachments/{attachmentId}', [SupportController::class, 'downloadAttachment'], ['auth', 'verified']);
        $r->get('/messages', [SupportController::class, 'messages'], ['auth', 'verified']);
        $r->get('/knowledge-base', [SupportController::class, 'knowledgeBase'], ['auth', 'verified']);

        // ---------- Documents & downloads ----------
        $r->get('/documents', [DocumentController::class, 'index'], ['auth', 'verified']);
        $r->get('/download/document/{id}', [DocumentController::class, 'download'], ['auth', 'verified']);
        $r->get('/profile/photo', [ProfileController::class, 'photo'], ['auth']);

        // ---------- Notifications ----------
        $r->get('/notifications', [NotificationController::class, 'index'], ['auth', 'verified']);
        $r->post('/notifications/read-all', [NotificationController::class, 'markAllRead'], ['auth', 'verified', 'csrf']);
        $r->post('/notifications/{id}/read', [NotificationController::class, 'markRead'], ['auth', 'verified', 'csrf']);

        // ---------- Search ----------
        $r->get('/search', [SearchController::class, 'index'], ['auth', 'verified']);
        $r->get('/api/search', [SearchController::class, 'api'], ['auth', 'verified']);

        // ---------- Profile & settings ----------
        $r->get('/profile', [ProfileController::class, 'show'], ['auth', 'verified']);
        $r->post('/profile', [ProfileController::class, 'update'], ['auth', 'verified', 'csrf']);
        $r->post('/profile/photo', [ProfileController::class, 'uploadPhoto'], ['auth', 'verified', 'csrf']);
        $r->post('/profile/password', [ProfileController::class, 'changePassword'], ['auth', 'verified', 'csrf']);
        $r->get('/settings', [SettingsController::class, 'index'], ['auth', 'verified']);
        $r->post('/settings', [SettingsController::class, 'update'], ['auth', 'verified', 'csrf']);
        $r->get('/settings/notifications', [SettingsController::class, 'notifications'], ['auth', 'verified']);
        $r->post('/settings/notifications', [SettingsController::class, 'updateNotifications'], ['auth', 'verified', 'csrf']);
        $r->post('/settings/deactivate', [SettingsController::class, 'requestDeactivation'], ['auth', 'verified', 'csrf']);

        // ---------- Security ----------
        $r->get('/settings/security', [SecurityController::class, 'index'], ['auth', 'verified']);
        $r->get('/settings/security/sessions', [SecurityController::class, 'sessions'], ['auth', 'verified']);
        $r->post('/settings/security/sessions/{id}/revoke', [SecurityController::class, 'revokeSession'], ['auth', 'verified', 'csrf']);
        $r->post('/settings/security/sessions/revoke-others', [SecurityController::class, 'revokeOthers'], ['auth', 'verified', 'csrf']);
        $r->get('/settings/security/history', [SecurityController::class, 'history'], ['auth', 'verified']);
        $r->get('/settings/security/2fa', [SecurityController::class, 'twoFactorSetup'], ['auth', 'verified']);
        $r->post('/settings/security/2fa/enable', [SecurityController::class, 'enableTwoFactor'], ['auth', 'verified', 'csrf']);
        $r->post('/settings/security/2fa/disable', [SecurityController::class, 'disableTwoFactor'], ['auth', 'verified', 'csrf']);

        // ---------- Legal (public placeholders) ----------
        $r->get('/legal/terms', [LegalController::class, 'terms']);
        $r->get('/legal/privacy', [LegalController::class, 'privacy']);
        $r->get('/legal/refund', [LegalController::class, 'refund']);
        $r->get('/legal/service-agreement', [LegalController::class, 'serviceAgreement']);

        // ---------- Payment webhooks (signature-authenticated, no session) ----------
        $r->post('/webhooks/paystack', [WebhookController::class, 'paystack']);
        $r->post('/webhooks/flutterwave', [WebhookController::class, 'flutterwave']);

        // ---------- Health check (no secrets exposed) ----------
        $r->get('/health', [DashboardController::class, 'health']);
    }
}
