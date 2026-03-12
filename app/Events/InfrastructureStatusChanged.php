<?php

namespace App\Events;

use App\Models\InfrastructureItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InfrastructureStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithBroadcasting, SerializesModels;

    public $itemId;
    public $regionId;
    public $districtId;
    public $schoolId;
    public $payload;

    public function __construct(InfrastructureItem $item, array $scope, array $payload = [])
    {
        $this->itemId = $item->id;
        $this->regionId = $scope['region_id'] ?? null;
        $this->districtId = $scope['district_id'] ?? null;
        $this->schoolId = $scope['school_id'] ?? null;
        $this->payload = $payload;
    }

    public function broadcastOn(): Channel
    {
        if ($this->schoolId) return new Channel("school.{$this->schoolId}");
        if ($this->districtId) return new Channel("district.{$this->districtId}");
        return new Channel("region.{$this->regionId}");
    }

    public function broadcastAs(): string
    {
        return 'infrastructure.status-changed';
    }
}
