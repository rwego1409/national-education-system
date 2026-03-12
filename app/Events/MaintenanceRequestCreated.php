<?php

namespace App\Events;

use App\Models\InfrastructureItem;
use App\Models\InfrastructureMaintenanceLog;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaintenanceRequestCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithBroadcasting, SerializesModels;

    public $itemId;
    public $maintenanceLogId;
    public $regionId;
    public $districtId;
    public $schoolId;
    public $type;
    public $isEmergency;

    public function __construct(InfrastructureItem $item, InfrastructureMaintenanceLog $log)
    {
        $this->itemId = $item->id;
        $this->maintenanceLogId = $log->id;
        $this->regionId = $item->region_id;
        $this->districtId = $item->district_id;
        $this->schoolId = $item->school_id;
        $this->type = $log->type;
        $this->isEmergency = $log->type === 'emergency_repair';
    }

    public function broadcastOn(): Channel
    {
        if ($this->isEmergency) {
            // Escalate emergency to district/region level
            if ($this->districtId) return new Channel("district.{$this->districtId}");
            return new Channel("region.{$this->regionId}");
        }

        if ($this->schoolId) return new Channel("school.{$this->schoolId}");
        if ($this->districtId) return new Channel("district.{$this->districtId}");
        return new Channel("region.{$this->regionId}");
    }

    public function broadcastAs(): string
    {
        return 'maintenance.created';
    }
}
