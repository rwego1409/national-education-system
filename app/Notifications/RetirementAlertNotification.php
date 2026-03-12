<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RetirementAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected User $teacher;
    protected int $daysUntilRetirement;
    protected string $retirementDate;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $teacher, int $daysUntilRetirement, string $retirementDate)
    {
        $this->teacher = $teacher;
        $this->daysUntilRetirement = $daysUntilRetirement;
        $this->retirementDate = $retirementDate;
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
        $urgencyLine = match(true) {
            $this->daysUntilRetirement <= 30 => 'URGENT: Retirement is imminent.',
            $this->daysUntilRetirement <= 90 => 'Action required: Retirement approaching.',
            default => 'Reminder: Retirement scheduled.',
        };

        $schoolName = $this->teacher->school->name ?? 'N/A';
        
        return (new MailMessage)
            ->subject("Retirement Alert: {$this->teacher->name} - {$this->daysUntilRetirement} days remaining")
            ->line($urgencyLine)
            ->line("Teacher: {$this->teacher->name}")
            ->line("TSC Number: {$this->teacher->tsc_number}")
            ->line("Current School: {$schoolName}")
            ->line("Expected Retirement Date: {$this->retirementDate}")
            ->line("Days Until Retirement: {$this->daysUntilRetirement}")
            ->line('')
            ->line('Please arrange for:')
            ->line('• Handover documentation')
            ->line('• Final performance review')
            ->line('• Benefit settlement process')
            ->line('• Replacement teacher posting')
            ->action('View Teacher Profile', url('/dashboard'))
            ->line('Contact your District Education Officer or Regional Education Officer for assistance.')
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
            'current_school' => $this->teacher->school->name ?? 'N/A',
            'retirement_date' => $this->retirementDate,
            'days_until_retirement' => $this->daysUntilRetirement,
            'message' => "Teacher {$this->teacher->name} will retire in {$this->daysUntilRetirement} days.",
            'alert_level' => match(true) {
                $this->daysUntilRetirement <= 30 => 'critical',
                $this->daysUntilRetirement <= 90 => 'high',
                default => 'normal',
            },
            'timestamp' => now()->timestamp,
        ];
    }
}
