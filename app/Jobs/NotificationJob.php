<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\UsageWarningNotification;
use App\Notifications\SessionExpiryNotification;
use App\Notifications\PaymentReminderNotification;
use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries = 3;

    protected string $type;
    protected array $data;

    /**
     * Create a new job instance.
     */
    public function __construct(string $type, array $data)
    {
        $this->type = $type;
        $this->data = $data;
    }

    /**
     * Execute the notification job.
     */
    public function handle(SmsService $smsService): void
    {
        Log::info("NotificationJob: Processing {$this->type} notification", $this->data);

        try {
            switch ($this->type) {
                case 'usage_warning':
                    $this->sendUsageWarning();
                    break;
                case 'session_expiry':
                    $this->sendSessionExpiry();
                    break;
                case 'payment_reminder':
                    $this->sendPaymentReminder();
                    break;
                case 'welcome_sms':
                    $this->sendWelcomeSms($smsService);
                    break;
                case 'voucher_sms':
                    $this->sendVoucherSms($smsService);
                    break;
                default:
                    Log::warning("NotificationJob: Unknown notification type: {$this->type}");
            }
        } catch (\Exception $e) {
            Log::error("NotificationJob: Failed to send {$this->type} notification", [
                'error' => $e->getMessage(),
                'data' => $this->data,
            ]);
            throw $e;
        }
    }

    /**
     * Send usage warning notification.
     */
    private function sendUsageWarning(): void
    {
        $user = User::find($this->data['user_id']);
        if (!$user) {
            Log::warning('NotificationJob: User not found for usage warning', $this->data);
            return;
        }

        $notification = new UsageWarningNotification(
            $this->data['usage_percentage'],
            $this->data['remaining_amount'],
            $this->data['limit_type']
        );

        $user->notify($notification);

        Log::info("NotificationJob: Usage warning sent to {$user->email}");
    }

    /**
     * Send session expiry notification.
     */
    private function sendSessionExpiry(): void
    {
        $user = User::find($this->data['user_id']);
        if (!$user) {
            Log::warning('NotificationJob: User not found for session expiry', $this->data);
            return;
        }

        $notification = new SessionExpiryNotification(
            $this->data['session_id'],
            $this->data['reason'],
            $this->data['duration_minutes'] ?? 0,
            $this->data['data_used_mb'] ?? 0
        );

        $user->notify($notification);

        Log::info("NotificationJob: Session expiry notification sent to {$user->email}");
    }

    /**
     * Send payment reminder notification.
     */
    private function sendPaymentReminder(): void
    {
        $user = User::find($this->data['user_id']);
        if (!$user) {
            Log::warning('NotificationJob: User not found for payment reminder', $this->data);
            return;
        }

        $notification = new PaymentReminderNotification(
            $this->data['amount'],
            $this->data['due_date'],
            $this->data['plan_name'] ?? 'Internet Plan'
        );

        $user->notify($notification);

        Log::info("NotificationJob: Payment reminder sent to {$user->email}");
    }

    /**
     * Send welcome SMS to new user.
     */
    private function sendWelcomeSms(SmsService $smsService): void
    {
        if (empty($this->data['phone']) || empty($this->data['name'])) {
            Log::warning('NotificationJob: Missing phone or name for welcome SMS', $this->data);
            return;
        }

        $message = sprintf(
            "Welcome to NetRator, %s! Your account is now active. Visit %s to manage your internet plans and usage. Support: %s",
            $this->data['name'],
            config('app.url'),
            config('netrater.support_phone', '+1234567890')
        );

        $smsService->sendSms($this->data['phone'], $message);

        Log::info("NotificationJob: Welcome SMS sent to {$this->data['phone']}");
    }

    /**
     * Send voucher SMS.
     */
    private function sendVoucherSms(SmsService $smsService): void
    {
        if (empty($this->data['phone']) || empty($this->data['voucher_code'])) {
            Log::warning('NotificationJob: Missing phone or voucher code for voucher SMS', $this->data);
            return;
        }

        $message = sprintf(
            "Your NetRator voucher: %s\nPlan: %s\nValid until: %s\nRedeem at: %s",
            $this->data['voucher_code'],
            $this->data['plan_name'] ?? 'Internet Plan',
            $this->data['expires_at'] ?? 'N/A',
            config('app.url') . '/vouchers/redeem'
        );

        $smsService->sendSms($this->data['phone'], $message);

        Log::info("NotificationJob: Voucher SMS sent to {$this->data['phone']}");
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("NotificationJob: {$this->type} notification failed", [
            'error' => $exception->getMessage(),
            'data' => $this->data,
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
