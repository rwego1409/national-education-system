<?php

namespace App\Http\Controllers\Api;

use App\Models\InfrastructureItem;
use App\Models\InfrastructureInspection;
use App\Models\InfrastructureMaintenanceLog;
use App\Models\InfrastructureAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Events\InfrastructureStatusChanged;
use App\Events\MaintenanceRequestCreated;
use App\Notifications\InfrastructureStatusNotification;
use App\Notifications\ApprovalRequiredNotification;

class InfrastructureController
{
    /**
     * List infrastructure items (scoped by user jurisdiction)
     */
    public function index(Request $request)
    {
        $scope = $request->get('user_scope', []);
        
        $query = InfrastructureItem::query();
        
        if ($scope['region_id'] ?? null) {
            $query->where('region_id', $scope['region_id']);
        } elseif ($scope['district_id'] ?? null) {
            $query->where('district_id', $scope['district_id']);
        } elseif ($scope['school_id'] ?? null) {
            $query->where('school_id', $scope['school_id']);
        }
        
        // optional filters
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        
        return response()->json([
            'data' => $query->paginate(20)
        ]);
    }

    /**
     * Get infrastructure item detail with maintenance logs and inspections
     */
    public function show(InfrastructureItem $item, Request $request)
    {
        $this->authorize('view', $item);
        
        return response()->json([
            'data' => $item,
            'maintenance_logs' => $item->maintenanceLogs()->latest()->limit(10)->get(),
            'inspections' => $item->inspections()->latest()->limit(5)->get(),
            'audit_logs' => $item->auditLogs()->latest()->limit(10)->get(),
        ]);
    }

    /**
     * Create infrastructure item
     */
    public function store(Request $request)
    {
        $scope = $request->get('user_scope', []);
        $user = Auth::user();
        
        $validated = $request->validate([
            'item_code' => 'required|string|unique:infrastructure_items',
            'category' => 'required|string',
            'sub_category' => 'nullable|string',
            'name' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'capacity' => 'nullable|integer',
            'year_built' => 'nullable|integer|min:1900|max:2099',
            'estimated_value' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);
        
        $validated['school_id'] = $scope['school_id'] ?? null;
        $validated['ward_id'] = $scope['ward_id'] ?? null;
        $validated['district_id'] = $scope['district_id'] ?? null;
        $validated['region_id'] = $scope['region_id'] ?? null;
        $validated['created_by'] = $user->id;
        $validated['status'] = 'active';
        $validated['condition'] = 'good';
        
        $item = InfrastructureItem::create($validated);
        
        // Audit log
        InfrastructureAuditLog::create([
            'infrastructure_item_id' => $item->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role,
            'event' => 'created',
            'changes' => json_encode($validated),
        ]);
        
        return response()->json(['data' => $item], 201);
    }

    /**
     * Upload inspection (with photos and GPS)
     */
    public function inspect(InfrastructureItem $item, Request $request)
    {
        $this->authorize('update', $item);
        $user = Auth::user();
        
        $validated = $request->validate([
            'condition_at_inspection' => 'required|in:new,good,fair,poor,condemned',
            'comments' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:5120',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);
        
        // Store photos (simplified; in production use S3)
        $photoRefs = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('inspections', 'public');
                $photoRefs[] = ['path' => $path, 'uploaded_at' => now()];
            }
        }
        
        // Create inspection record
        $inspection = InfrastructureInspection::create([
            'infrastructure_item_id' => $item->id,
            'inspector_user_id' => $user->id,
            'inspection_date' => now()->toDateString(),
            'condition_at_inspection' => $validated['condition_at_inspection'],
            'comments' => $validated['comments'] ?? null,
            'photos' => $photoRefs,
        ]);
        
        // Update item condition
        $oldCondition = $item->condition;
        $item->update([
            'condition' => $validated['condition_at_inspection'],
            'last_inspection_at' => now(),
            'latitude' => $validated['latitude'] ?? $item->latitude,
            'longitude' => $validated['longitude'] ?? $item->longitude,
        ]);
        
        // If poor/condemned, auto-create maintenance request
        if (in_array($validated['condition_at_inspection'], ['poor', 'condemned'])) {
            $mainLog = InfrastructureMaintenanceLog::create([
                'infrastructure_item_id' => $item->id,
                'type' => 'inspection',
                'reported_by' => $user->id,
                'reported_at' => now(),
                'details' => "Auto-created from inspection: {$validated['condition_at_inspection']}",
                'status' => 'pending',
                'evidence' => ['inspection_id' => $inspection->id],
            ]);
            
            // Broadcast event
            event(new MaintenanceRequestCreated($item, $mainLog));
        }
        
        // Audit
        InfrastructureAuditLog::create([
            'infrastructure_item_id' => $item->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role,
            'event' => 'inspected',
            'changes' => json_encode(['condition' => $oldCondition . ' → ' . $validated['condition_at_inspection']]),
            'evidence_refs' => json_encode(['inspection_id' => $inspection->id, 'photos' => $photoRefs]),
        ]);
        
        return response()->json([
            'data' => $item,
            'inspection' => $inspection,
        ]);
    }

    /**
     * Request repair/maintenance
     */
    public function requestRepair(InfrastructureItem $item, Request $request)
    {
        $this->authorize('update', $item);
        $user = Auth::user();
        
        $validated = $request->validate([
            'type' => 'required|in:repair,emergency_repair,upgrade,planned_maintenance',
            'details' => 'required|string',
            'cost' => 'nullable|numeric',
            'evidence' => 'nullable|array',
        ]);
        
        $mainLog = InfrastructureMaintenanceLog::create([
            'infrastructure_item_id' => $item->id,
            'type' => $validated['type'],
            'reported_by' => $user->id,
            'reported_at' => now(),
            'details' => $validated['details'],
            'cost' => $validated['cost'] ?? null,
            'status' => 'pending',
            'evidence' => $validated['evidence'] ?? null,
        ]);
        
        // Broadcast event
        event(new MaintenanceRequestCreated($item, $mainLog));
        
        // Audit
        InfrastructureAuditLog::create([
            'infrastructure_item_id' => $item->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role,
            'event' => 'repair_requested',
            'changes' => json_encode(['type' => $validated['type'], 'status' => 'pending']),
            'evidence_refs' => json_encode(['maintenance_log_id' => $mainLog->id]),
        ]);
        
        return response()->json(['data' => $mainLog], 201);
    }

    /**
     * Approve or reject maintenance request
     */
    public function approveMaintenance(InfrastructureMaintenanceLog $log, Request $request)
    {
        $user = Auth::user();
        $item = $log->infrastructureItem;
        
        // Check role permission: DEO/REO/WEO can approve
        if (!in_array($user->role, ['deo', 'reo', 'weo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);
        
        $oldStatus = $log->status;
        $log->update([
            'status' => $validated['status'],
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
        
        // If approved and emergency, set item to under_repair
        if ($validated['status'] === 'approved' && $log->type === 'emergency_repair') {
            $item->update(['status' => 'under_repair']);
        }
        
        // Broadcast
        event(new InfrastructureStatusChanged($item, [
            'region_id' => $item->region_id,
            'district_id' => $item->district_id,
            'school_id' => $item->school_id,
        ], [
            'status' => 'maintenance_' . $validated['status'],
            'old_status' => $oldStatus,
        ]));
        
        // Audit
        InfrastructureAuditLog::create([
            'infrastructure_item_id' => $item->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role,
            'event' => 'maintenance_' . $validated['status'],
            'changes' => json_encode(['maintenance_status' => $oldStatus . ' → ' . $validated['status']]),
        ]);
        
        return response()->json(['data' => $log]);
    }

    /**
     * Change infrastructure status (condemn, decommission, demolish, archive)
     */
    public function changeStatus(InfrastructureItem $item, Request $request)
    {
        $this->authorize('update', $item);
        $user = Auth::user();
        
        // Only DEO/REO can change status
        if (!in_array($user->role, ['deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'status' => 'required|in:active,under_repair,condemned,decommissioned,demolished,archived',
            'reason' => 'required|string',
            'evidence' => 'nullable|array',
        ]);
        
        $oldStatus = $item->status;
        $oldCondition = $item->condition;
        
        // Condemn implies condition = condemned
        if ($validated['status'] === 'condemned') {
            $item->update(['condition' => 'condemned']);
        }
        
        $item->update([
            'status' => $validated['status'],
            'updated_by' => $user->id,
        ]);
        
        // If moving to archived, create archive entry
        if ($validated['status'] === 'archived') {
            DB::table('archived_infrastructure_items')->insert([
                'original_id' => $item->id,
                'data' => json_encode($item->toArray()),
                'archived_by' => $user->id,
                'archived_at' => now(),
                'archive_reason' => $validated['reason'],
                'retention_expires_at' => now()->addYears(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        // Broadcast
        event(new InfrastructureStatusChanged($item, [
            'region_id' => $item->region_id,
            'district_id' => $item->district_id,
            'school_id' => $item->school_id,
        ], [
            'old_status' => $oldStatus,
            'new_status' => $validated['status'],
            'old_condition' => $oldCondition,
            'reason' => $validated['reason'],
        ]));
        
        // Dispatch notifications
        $notificationRecipients = $this->getInfrastructureNotificationRecipients($item, $validated['status']);
        Notification::send($notificationRecipients, new InfrastructureStatusNotification($item, $oldStatus, $validated['status'], [
            'school_name' => $item->school->name ?? 'Unknown School',
            'condition_notes' => $validated['reason'],
        ]));
        
        // Audit
        InfrastructureAuditLog::create([
            'infrastructure_item_id' => $item->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role,
            'event' => 'status_changed',
            'changes' => json_encode([
                'status' => $oldStatus . ' → ' . $validated['status'],
                'reason' => $validated['reason'],
            ]),
            'evidence_refs' => json_encode($validated['evidence'] ?? []),
        ]);
        
        return response()->json(['data' => $item]);
    }

    /**
     * Get aggregated summary (counts by status/category, maintenance queue, etc.)
     */
    public function summary(Request $request)
    {
        $scope = $request->get('user_scope', []);
        
        $query = InfrastructureItem::query();
        
        if ($scope['region_id'] ?? null) {
            $query->where('region_id', $scope['region_id']);
        } elseif ($scope['district_id'] ?? null) {
            $query->where('district_id', $scope['district_id']);
        } elseif ($scope['school_id'] ?? null) {
            $query->where('school_id', $scope['school_id']);
        }
        
        $items = $query->get();
        
        $summary = [
            'total_items' => $items->count(),
            'by_status' => $items->groupBy('status')->mapWithKeys(fn($g, $k) => [$k => $g->count()]),
            'by_condition' => $items->groupBy('condition')->mapWithKeys(fn($g, $k) => [$k => $g->count()]),
            'by_category' => $items->groupBy('category')->mapWithKeys(fn($g, $k) => [$k => $g->count()]),
            'pending_maintenance' => InfrastructureMaintenanceLog::where('status', 'pending')->count(),
            'under_repair' => $items->where('status', 'under_repair')->count(),
            'condemned' => $items->where('condition', 'condemned')->count(),
        ];
        
        return response()->json(['data' => $summary]);
    }

    /**
     * Get notification recipients for infrastructure status changes
     */
    private function getInfrastructureNotificationRecipients(InfrastructureItem $item, string $newStatus): array
    {
        $recipients = [];
        $user = Auth::user();

        // Headteacher of the school
        if ($item->school_id) {
            $ht = $item->school->users()
                ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                ->first();
            if ($ht) $recipients[] = $ht;
        }

        // Ward Education Officer
        if ($item->school?->ward_id) {
            $aek = \App\Models\User::where('ward_id', $item->school->ward_id)
                ->whereHas('roles', fn($q) => $q->where('name', 'aek'))
                ->first();
            if ($aek) $recipients[] = $aek;
        }

        // District Education Officer (for critical items)
        if (in_array($newStatus, ['condemned', 'demolished']) && $item->school?->district_id) {
            $aet = \App\Models\User::where('district_id', $item->school->district_id)
                ->whereHas('roles', fn($q) => $q->where('name', 'aet'))
                ->first();
            if ($aet) $recipients[] = $aet;
        }

        return array_unique($recipients, SORT_REGULAR);
    }
}
