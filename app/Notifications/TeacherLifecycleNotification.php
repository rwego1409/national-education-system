<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherLifecycleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected User $teacher;
    protected string $status;
    protected array $payload;
    protected string $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $teacher, string $status, array $payload, string $action = 'status_changed')
    {
        $this->teacher = $teacher;
        $this->status = $status;
        $this->payload = $payload;
        $this->action = $action;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = match($this->status) {
            'retired' => 'Retirement Processed - ' . $this->teacher->name,
            'deceased' => 'Deceased Status Updated - ' . $this->teacher->name,
            'transferred' => 'Transfer Initiated - ' . $this->teacher->name,
            'terminated' => 'Termination Processed - ' . $this->teacher->name,
            default => 'Status Changed - ' . $this->teacher->name,
        };

        $message = match($this->status) {
            'retired' => "Teacher {$this->teacher->name} (TSC: {$this->teacher->tsc_number}) has been marked as retired effective {$this->payload['effective_date']}.",
            'deceased' => "Teacher {$this->teacher->name} (TSC: {$this->teacher->tsc_number}) has been registered as deceased.",
            'transferred' => "Teacher {$this->teacher->name} (TSC: {$this->teacher->tsc_number}) has initiated a transfer request to {$this->payload['destination_school']}.",
            'terminated' => "Teacher {$this->teacher->name} (TSC: {$this->teacher->tsc_number}) has been terminated.",
            default => "Teacher {$this->teacher->name} status has been updated.",
        };

        return (new MailMessage)
            ->subject($subject)
            ->line($message)
            ->line("Previous Status: {$this->payload['old_status']}")
            ->line("New Status: {$this->payload['new_status']}")
            ->action('View Details', url('/dashboard'))
            ->line('This is an automated notification from the National Education Management System.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'teacher_id' => $this->teacher->id,
            'teacher_name' => $this->teacher->name,
            'tsc_number' => $this->teacher->tsc_number,
            'action' => $this->action,
            'old_status' => $this->payload['old_status'],
            'new_status' => $this->payload['new_status'],
            'message' => "Teacher {$this->teacher->name} status changed from {$this->payload['old_status']} to {$this->payload['new_status']}.",
            'effective_date' => $this->payload['effective_date'] ?? now()->format('Y-m-d'),
            'timestamp' => now()->timestamp,
        ];
    }
}
