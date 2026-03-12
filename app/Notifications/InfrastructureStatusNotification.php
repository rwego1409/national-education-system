<?php

namespace App\Notifications;

use App\Models\InfrastructureItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InfrastructureStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected InfrastructureItem $item;
    protected string $oldStatus;
    protected string $newStatus;
    protected array $payload;

    /**
     * Create a new notification instance.
     */
    public function __construct(InfrastructureItem $item, string $oldStatus, string $newStatus, array $payload = [])
    {
        $this->item = $item;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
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
        $subject = match($this->newStatus) {
            'needs_repair' => 'Infrastructure Alert: Repair Needed - ' . $this->item->name,
            'under_repair' => 'Infrastructure Update: Repair In Progress - ' . $this->item->name,
            'condemned' => 'Infrastructure Alert: Item Condemned - ' . $this->item->name,
            'decommissioned' => 'Infrastructure Update: Item Decommissioned - ' . $this->item->name,
            default => 'Infrastructure Status Updated - ' . $this->item->name,
        };

        $details = "Item: {$this->item->name}\n";
        $details .= "Type: {$this->item->item_type}\n";
        $school_name = $this->payload['school_name'] ?? 'N/A';
        $details .= "School: {$school_name}\n";
        $details .= "Previous Status: {$this->oldStatus}\n";
        $details .= "New Status: {$this->newStatus}\n";

        if ($this->payload['condition_notes'] ?? null) {
            $condition_notes = $this->payload['condition_notes'];
            $details .= "Notes: {$condition_notes}\n";
        }

        return (new MailMessage)
            ->subject($subject)
            ->line("Infrastructure item status has been updated.")
            ->line($details)
            ->action('View Infrastructure', url('/dashboard'))
            ->line('This is an automated notification from the National Education Management System.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'item_id' => $this->item->id,
            'item_name' => $this->item->name,
            'item_type' => $this->item->item_type,
            'school_id' => $this->item->school_id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'message' => "{$this->item->name} status changed from {$this->oldStatus} to {$this->newStatus}.",
            'condition' => $this->item->condition_rating,
            'condition_notes' => $this->payload['condition_notes'] ?? null,
            'school_name' => $this->payload['school_name'] ?? null,
            'timestamp' => now()->timestamp,
        ];
    }
}
