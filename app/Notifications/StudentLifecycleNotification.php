<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentLifecycleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected User $student;
    protected string $status;
    protected array $payload;
    protected string $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $student, string $status, array $payload, string $action = 'status_changed')
    {
        $this->student = $student;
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
            'graduated' => 'Graduation Recorded - ' . $this->student->name,
            'transferred' => 'School Transfer Initiated - ' . $this->student->name,
            'dropped_out' => 'Dropout Status Updated - ' . $this->student->name,
            'suspended' => 'Suspension Recorded - ' . $this->student->name,
            default => 'Status Changed - ' . $this->student->name,
        };

        $message = match($this->status) {
            'graduated' => "Student {$this->student->name} has been marked as graduated on {$this->payload['graduation_date']}.",
            'transferred' => "Student {$this->student->name} has initiated a transfer to {$this->payload['destination_school']}.",
            'dropped_out' => "Student {$this->student->name} has been registered as dropped out.",
            'suspended' => "Student {$this->student->name} has been suspended effective {$this->payload['suspension_date']}.",
            default => "Student {$this->student->name} status has been updated.",
        };

        return (new MailMessage)
            ->subject($subject)
            ->line($message)
            ->line("Form/Class: {$this->payload['form']}") 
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
            'student_id' => $this->student->id,
            'student_name' => $this->student->name,
            'form' => $this->payload['form'] ?? 'N/A',
            'action' => $this->action,
            'old_status' => $this->payload['old_status'],
            'new_status' => $this->payload['new_status'],
            'message' => "Student {$this->student->name} status changed from {$this->payload['old_status']} to {$this->payload['new_status']}.",
            'effective_date' => $this->payload['graduation_date'] ?? $this->payload['suspension_date'] ?? now()->format('Y-m-d'),
            'timestamp' => now()->timestamp,
        ];
    }
}
