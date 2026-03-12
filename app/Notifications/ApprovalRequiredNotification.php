<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApprovalRequiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $type;
    protected User $subject;
    protected array $payload;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $type, User $subject, array $payload)
    {
        $this->type = $type;
        $this->subject = $subject;
        $this->payload = $payload;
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
        $subject = match($this->type) {
            'teacher_transfer' => 'Approval Required: Teacher Transfer Request',
            'student_transfer' => 'Approval Required: Student Transfer Request',
            'staff_posting' => 'Approval Required: Staff Posting',
            'infrastructure_repair' => 'Approval Required: Infrastructure Repair Request',
            'teacher_appointment' => 'Approval Required: Teacher Appointment',
            default => 'Approval Required',
        };

        $message = match($this->type) {
            'teacher_transfer' => "Teacher {$this->subject->name} (TSC: {$this->subject->tsc_number}) has requested a transfer from {$this->payload['current_school']} to {$this->payload['destination_school']}. Reason: {$this->payload['reason']}",
            'student_transfer' => "Student {$this->subject->name} has requested a transfer from {$this->payload['current_school']} to {$this->payload['destination_school']}.",
            'staff_posting' => "New staff posting awaits your approval: {$this->payload['teacher_name']} to {$this->payload['destination_school']}.",
            'infrastructure_repair' => "Emergency repair request for {$this->payload['item_name']} at {$this->payload['school_name']}. Cost estimate: TSH {$this->payload['estimated_cost']}",
            'teacher_appointment' => "Teacher {$this->subject->name} appointment awaits approval. TSC: {$this->subject->tsc_number}, School: {$this->payload['school_name']}",
            default => "An approval request requires your attention.",
        };

        return (new MailMessage)
            ->subject($subject)
            ->line($message)
            ->action('Review & Approve', url("/dashboard/approvals/{$this->type}"))
            ->line('Please review and take appropriate action within 5 business days.')
            ->line('This is an automated notification from the National Education Management System.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'approval_type' => $this->type,
            'subject_id' => $this->subject->id,
            'subject_name' => $this->subject->name,
            'payload' => $this->payload,
            'message' => match($this->type) {
                'teacher_transfer' => "Transfer approval: {$this->subject->name} from {$this->payload['current_school']} to {$this->payload['destination_school']}",
                'student_transfer' => "Transfer approval: {$this->subject->name} from {$this->payload['current_school']} to {$this->payload['destination_school']}",
                'staff_posting' => "Posting approval: {$this->payload['teacher_name']} to {$this->payload['destination_school']}",
                'infrastructure_repair' => "Repair approval: {$this->payload['item_name']} at {$this->payload['school_name']}",
                'teacher_appointment' => "Appointment approval: {$this->subject->name} at {$this->payload['school_name']}",
                default => "Approval required for {$this->type}",
            },
            'priority' => $this->payload['priority'] ?? 'normal',
            'deadline' => now()->addDays(5)->format('Y-m-d'),
            'timestamp' => now()->timestamp,
        ];
    }
}
