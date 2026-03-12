<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TeacherStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithBroadcasting, SerializesModels;

    public $teacherId;
    public $regionId;
    public $districtId;
    public $schoolId;
    public $payload;

    public function __construct(User $teacher, array $scope, array $payload = [])
    {
        $this->teacherId = $teacher->id;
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
        return 'teacher.status-changed';
    }
}
