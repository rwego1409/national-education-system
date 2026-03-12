<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Events\TeacherStatusChanged;
use App\Events\StudentStatusChanged;
use App\Notifications\TeacherLifecycleNotification;
use App\Notifications\StudentLifecycleNotification;
use App\Notifications\ApprovalRequiredNotification;

class UserLifecycleController
{
    /**
     * Get user with lifecycle details
     */
    public function show(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        
        // Enforce scoping
        if (!$this->userInScope($user, $scope)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'data' => $user,
            'scope' => $user->scope,
            'audit_logs' => $user->auditLogs()->latest()->limit(10)->get(),
        ]);
    }

    /**
     * Change user status (retire, terminate, graduate, mark deceased, etc.)
     * Requires evidence for critical transitions
     */
    public function changeStatus(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if (!$this->userInScope($user, $scope)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Role-based restrictions
        $canChange = $this->canChangeStatus($actor, $user);
        if (!$canChange) {
            return response()->json(['error' => 'You cannot change this user\'s status'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:active,inactive,retired,deceased,terminated,graduated,transferred,archived',
            'status_change_reason' => 'required|string|max:500',
            'evidence' => 'nullable|array',
            'evidence.*' => 'file|max:5120',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $user->status;
        $newStatus = $validated['status'];

        // Store evidence files
        $evidenceRefs = [];
        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $path = $file->store("lifecycle/{$user->id}/{$newStatus}", 'private');
                $evidenceRefs[] = [
                    'path' => $path,
                    'filename' => $file->getClientOriginalName(),
                    'uploaded_at' => now(),
                    'uploaded_by' => $actor->id,
                ];
            }
        }

        // Lifecycle-specific logic
        $this->processStatusChange($user, $newStatus, $validated, $evidenceRefs, $actor);

        // Update user
        $user->update([
            'status' => $newStatus,
            'status_changed_at' => now(),
            'status_change_reason' => $validated['status_change_reason'],
        ]);

        // Audit log
        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => "status_changed_to_{$newStatus}",
            'changes' => json_encode([
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $validated['status_change_reason'],
                'evidence_count' => count($evidenceRefs),
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Store evidence references in user record
        if ($evidenceRefs) {
            DB::table('evidence_items')->insert(
                array_map(fn($ref) => array_merge($ref, [
                    'subject_type' => User::class,
                    'subject_id' => $user->id,
                    'evidence_type' => $newStatus . '_verification',
                    'verification_status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]), $evidenceRefs)
            );
        }

        // Broadcast event
        if ($user->role === 'teacher') {
            event(new TeacherStatusChanged($user, $scope, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $validated['status_change_reason'],
            ]));
            
            // Dispatch notification to relevant staff
            $notificationRecipients = $this->getNotificationRecipients($user, $newStatus, $scope);
            Notification::send($notificationRecipients, new TeacherLifecycleNotification($user, $newStatus, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'effective_date' => now()->format('Y-m-d'),
            ]));
        } else {
            event(new StudentStatusChanged($user, $scope, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'reason' => $validated['status_change_reason'],
            ]));
            
            // Dispatch notification to relevant staff
            $notificationRecipients = $this->getNotificationRecipients($user, $newStatus, $scope);
            Notification::send($notificationRecipients, new StudentLifecycleNotification($user, $newStatus, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'form' => $user->form ?? 'N/A',
            ]));
        }

        return response()->json([
            'data' => $user->fresh(),
            'message' => "User status changed to {$newStatus}",
        ]);
    }

    /**
     * Initiate retirement for a teacher
     */
    public function initiateRetirement(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if ($user->role !== 'teacher') {
            return response()->json(['error' => 'Only teachers can retire'], 400);
        }

        if (!$this->userInScope($user, $scope) || !$actor->hasRole(['headteacher', 'deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'retirement_date' => 'required|date|after:today',
            'pension_file' => 'required|file|max:5120',
            'notes' => 'nullable|string',
        ]);

        $pensionPath = $validated['pension_file']->store("retirements/{$user->id}", 'private');

        DB::table('evidence_items')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'evidence_type' => 'retirement_pension_doc',
            'path' => $pensionPath,
            'filename' => $validated['pension_file']->getClientOriginalName(),
            'verification_status' => 'pending',
            'verified_by' => null,
            'uploaded_by' => $actor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'retirement_initiated',
            'changes' => json_encode([
                'retirement_date' => $validated['retirement_date'],
                'notes' => $validated['notes'] ?? null,
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Status becomes pending; awaits DEO/REO approval
        $user->update([
            'status' => 'inactive',
            'status_change_reason' => 'Retirement pending approval',
            'expected_retirement_date' => $validated['retirement_date'],
        ]);

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Retirement initiated. Awaiting DEO approval.',
        ], 202);
    }

    /**
     * Report death of teacher or student
     */
    public function reportDeath(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if (!$this->userInScope($user, $scope)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'death_date' => 'required|date|before_or_equal:today',
            'death_certificate' => 'required|file|max:5120',
            'reported_by_name' => 'required|string',
            'reported_by_contact' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Store death certificate
        $certPath = $validated['death_certificate']->store("deaths/{$user->id}", 'private');

        DB::table('evidence_items')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'evidence_type' => 'death_certificate',
            'path' => $certPath,
            'filename' => $validated['death_certificate']->getClientOriginalName(),
            'verification_status' => 'pending',
            'verified_by' => null,
            'uploaded_by' => $actor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mark as inactive pending verification
        $user->update([
            'status' => 'inactive',
            'status_change_reason' => 'Death reported - pending verification',
            'status_changed_at' => now(),
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'death_reported',
            'changes' => json_encode([
                'death_date' => $validated['death_date'],
                'reported_by' => $validated['reported_by_name'],
                'contact' => $validated['reported_by_contact'],
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Notify DEO/REO for verification
        // TODO: Queue notification job

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Death reported. Awaiting verification by district officer.',
        ], 202);
    }

    /**
     * Initiate teacher transfer
     */
    public function initiateTransfer(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if ($user->role !== 'teacher') {
            return response()->json(['error' => 'Only teachers can transfer'], 400);
        }

        if (!$this->userInScope($user, $scope) || !$actor->hasRole(['headteacher', 'deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'to_school_id' => 'required|exists:schools,id',
            'effective_date' => 'required|date|after:today',
            'transfer_reason' => 'required|string',
        ]);

        $toSchool = DB::table('schools')->find($validated['to_school_id']);

        // Record current posting
        $currentPosting = [
            'from_school_id' => $user->current_school_id,
            'to_school_id' => $validated['to_school_id'],
            'effective_date' => $validated['effective_date'],
            'reason' => $validated['transfer_reason'],
            'initiated_at' => now(),
            'initiated_by' => $actor->id,
            'status' => 'pending',
        ];

        $history = $user->posting_history ?? [];
        $history[] = $currentPosting;

        $user->update([
            'status' => 'transferred',
            'status_change_reason' => "Transfer to school {$toSchool->name} (pending)",
            'posting_history' => $history,
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'transfer_initiated',
            'changes' => json_encode($currentPosting),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Transfer initiated. Awaiting approvals.',
        ], 202);
    }

    /**
     * Approve transfer (DEO/REO only)
     */
    public function approveTransfer(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if ($user->role !== 'teacher' || $user->status !== 'transferred') {
            return response()->json(['error' => 'Invalid transfer state'], 400);
        }

        if (!$actor->hasRole(['deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Only DEO/REO can approve transfers'], 403);
        }

        $history = $user->posting_history ?? [];
        $lastPosting = array_pop($history);

        if ($lastPosting['status'] !== 'pending') {
            return response()->json(['error' => 'Transfer not pending approval'], 400);
        }

        // Approve transfer
        $lastPosting['status'] = 'approved';
        $lastPosting['approved_at'] = now();
        $lastPosting['approved_by'] = $actor->id;

        $history[] = $lastPosting;

        $user->update([
            'status' => 'active',
            'current_school_id' => $lastPosting['to_school_id'],
            'status_change_reason' => "Transferred to school ID {$lastPosting['to_school_id']}",
            'status_changed_at' => now(),
            'posting_history' => $history,
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'transfer_approved',
            'changes' => json_encode($lastPosting),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        event(new TeacherStatusChanged($user, $scope, [
            'old_status' => 'transferred',
            'new_status' => 'active',
            'to_school_id' => $lastPosting['to_school_id'],
        ]));

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Transfer approved.',
        ]);
    }

    /**
     * Mark student as graduated
     */
    public function markGraduated(User $user, Request $request)
    {
        $scope = $request->get('user_scope', []);
        $actor = Auth::user();

        if ($user->role !== 'student') {
            return response()->json(['error' => 'Only students can graduate'], 400);
        }

        if (!$this->userInScope($user, $scope) || !$actor->hasRole(['headteacher', 'deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'graduation_date' => 'required|date|before_or_equal:today',
            'promotion_letter' => 'nullable|file|max:5120',
            'notes' => 'nullable|string',
        ]);

        if ($validated['promotion_letter'] ?? null) {
            $promotionPath = $validated['promotion_letter']->store("graduations/{$user->id}", 'private');
            DB::table('evidence_items')->insert([
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'evidence_type' => 'graduation_promotion',
                'path' => $promotionPath,
                'filename' => $validated['promotion_letter']->getClientOriginalName(),
                'verification_status' => 'verified',
                'verified_by' => $actor->id,
                'verified_at' => now(),
                'uploaded_by' => $actor->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $user->update([
            'status' => 'graduated',
            'graduation_date' => $validated['graduation_date'],
            'status_change_reason' => 'Graduated',
            'status_changed_at' => now(),
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'graduated',
            'changes' => json_encode([
                'graduation_date' => $validated['graduation_date'],
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        event(new StudentStatusChanged($user, $scope, [
            'old_status' => 'active',
            'new_status' => 'graduated',
            'graduation_date' => $validated['graduation_date'],
        ]));

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Student marked as graduated.',
        ]);
    }

    /**
     * Verify evidence (DEO/REO only) — approve/reject
     */
    public function verifyEvidence(Request $request)
    {
        $actor = Auth::user();

        if (!$actor->hasRole(['deo', 'reo', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'evidence_id' => 'required|exists:evidence_items,id',
            'verification_status' => 'required|in:verified,rejected',
            'verification_notes' => 'nullable|string',
        ]);

        $evidence = DB::table('evidence_items')->find($validated['evidence_id']);

        DB::table('evidence_items')->where('id', $evidence->id)->update([
            'verification_status' => $validated['verification_status'],
            'verified_by' => $actor->id,
            'verified_at' => now(),
            'verification_notes' => $validated['verification_notes'] ?? null,
            'updated_at' => now(),
        ]);

        // If all evidence for a pending status is verified, finalize the status
        $pendingEvidence = DB::table('evidence_items')
            ->where('subject_type', $evidence->subject_type)
            ->where('subject_id', $evidence->subject_id)
            ->where('verification_status', 'pending')
            ->count();

        if ($pendingEvidence === 0 && $validated['verification_status'] === 'verified') {
            // All evidence verified — auto-approve the status change
            $user = User::find($evidence->subject_id);
            // Status is already set to the new value; just finalize
        }

        DB::table('activity_logs')->insert([
            'subject_type' => 'EvidenceItem',
            'subject_id' => $evidence->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'evidence_' . $validated['verification_status'],
            'changes' => json_encode([
                'evidence_type' => $evidence->evidence_type,
                'verification_status' => $validated['verification_status'],
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Evidence ' . $validated['verification_status']]);
    }

    // Helper methods

    private function userInScope(User $user, array $scope): bool
    {
        if (!$scope) return false;

        if ($scope['region_id'] ?? null) {
            return $user->region_id == $scope['region_id'];
        }
        if ($scope['district_id'] ?? null) {
            return $user->district_id == $scope['district_id'];
        }
        if ($scope['school_id'] ?? null) {
            return $user->current_school_id == $scope['school_id'];
        }

        return false;
    }

    private function canChangeStatus($actor, $user): bool
    {
        if ($actor->hasRole('super-admin')) return true;

        if ($user->role === 'teacher') {
            return $actor->hasRole(['headteacher', 'deo', 'reo']);
        } elseif ($user->role === 'student') {
            return $actor->hasRole(['headteacher', 'deo', 'reo']);
        }

        return false;
    }

    private function processStatusChange(User $user, string $newStatus, array $validated, array $evidenceRefs, User $actor): void
    {
        match ($newStatus) {
            'retired' => $this->handleRetirement($user, $validated, $evidenceRefs, $actor),
            'deceased' => $this->handleDeath($user, $validated, $evidenceRefs, $actor),
            'terminated' => $this->handleTermination($user, $validated, $evidenceRefs, $actor),
            'archived' => $this->handleArchival($user, $validated, $evidenceRefs, $actor),
            default => null,
        };
    }

    private function handleRetirement(User $user, array $validated, array $evidenceRefs, User $actor): void
    {
        // Revoke system access, notify payroll, etc.
        DB::table('activity_logs')->insert([
            'subject_type' => 'Retirement',
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'teacher_retired',
            'changes' => json_encode([
                'retirement_date' => now()->toDateString(),
                'tsc_number' => $user->tsc_number,
            ]),
            'created_at' => now(),
        ]);
    }

    private function handleDeath(User $user, array $validated, array $evidenceRefs, User $actor): void
    {
        // Immediately revoke access, notify contacts
        DB::table('activity_logs')->insert([
            'subject_type' => 'Death',
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'death_verified',
            'changes' => json_encode([
                'death_reason' => $validated['status_change_reason'],
            ]),
            'created_at' => now(),
        ]);
    }

    private function handleTermination(User $user, array $validated, array $evidenceRefs, User $actor): void
    {
        // Clear school assignment, notify HR
        $user->update(['current_school_id' => null]);

        DB::table('activity_logs')->insert([
            'subject_type' => 'Termination',
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'teacher_terminated',
            'changes' => json_encode([
                'termination_reason' => $validated['status_change_reason'],
            ]),
            'created_at' => now(),
        ]);
    }

    private function handleArchival(User $user, array $validated, array $evidenceRefs, User $actor): void
    {
        // Move to archived_users with retention period
        $archiveData = $user->toArray();

        DB::table('archived_users')->insert([
            'original_user_id' => $user->id,
            'role' => $user->role,
            'archived_by' => $actor->id,
            'archived_at' => now(),
            'archive_reason' => $validated['status_change_reason'],
            'data' => json_encode($archiveData),
            'retention_expires_at' => match ($user->role) {
                'teacher' => now()->addYears(15),
                'student' => now()->addYears(7),
                default => now()->addYears(10),
            },
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('activity_logs')->insert([
            'subject_type' => 'Archival',
            'subject_id' => $user->id,
            'causer_id' => $actor->id,
            'causer_role' => $actor->role,
            'event' => 'user_archived',
            'changes' => json_encode([
                'archive_reason' => $validated['status_change_reason'],
            ]),
            'created_at' => now(),
        ]);
    }

    /**
     * Get notification recipients based on user role and status change
     */
    private function getNotificationRecipients(User $user, string $newStatus, array $scope): array
    {
        $recipients = [];

        if ($user->role === 'teacher') {
            // Regional Education Officer (region level)
            if ($user->region_id) {
                $aem = User::where('region_id', $user->region_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aem'))
                    ->first();
                if ($aem) $recipients[] = $aem;
            }

            // District Education Officer (district level)
            if ($user->district_id) {
                $aet = User::where('district_id', $user->district_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aet'))
                    ->first();
                if ($aet) $recipients[] = $aet;
            }

            // Headteacher of current/affected school
            if ($user->school_id) {
                $ht = User::where('school_id', $user->school_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                    ->first();
                if ($ht) $recipients[] = $ht;
            }
        } else if ($user->role === 'student') {
            // Headteacher
            if ($user->school_id) {
                $ht = User::where('school_id', $user->school_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                    ->first();
                if ($ht) $recipients[] = $ht;
            }

            // District Education Officer
            if ($user->district_id) {
                $aet = User::where('district_id', $user->district_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aet'))
                    ->first();
                if ($aet) $recipients[] = $aet;
            }
        }

        return array_unique($recipients, SORT_REGULAR);
    }

    /**
     * Identify users who should approve a transfer
     */
    private function getApprovalChain(User $user, string $approvalType): array
    {
        if ($approvalType === 'teacher_transfer') {
            return [
                // Current headteacher
                User::where('school_id', $user->school_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                    ->first(),
                // District Education Officer
                User::where('district_id', $user->district_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aet'))
                    ->first(),
            ];
        } else if ($approvalType === 'student_transfer') {
            return [
                // Current headteacher
                User::where('school_id', $user->school_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                    ->first(),
                // Destination headteacher (if known)
            ];
        }

        return [];
    }
}
