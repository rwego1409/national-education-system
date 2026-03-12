<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalSearchController extends Controller
{
    /**
     * Quick global search across people (users with any role).
     */
    public function people(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        $search = $request->input('q');
        $authUser = Auth::user();

        $query = User::with(['roles', 'scope.region', 'scope.district', 'scope.ward', 'scope.school'])
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tsc_number', 'like', "%{$search}%")
                    ->orWhere('check_number', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(25);

        if (!$authUser->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        $results = $query->get()->map(function ($user) {
            $role = $user->getRoleNames()->first();
            $scopeLabel = collect([
                $user->scope?->region?->name,
                $user->scope?->district?->name,
                $user->scope?->ward?->name,
                $user->scope?->school?->name,
            ])->filter()->implode(' • ');

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $role,
                'status' => $user->status,
                'scope_label' => $scopeLabel,
                'show_url' => route('users.show', $user),
            ];
        });

        return response()->json(['data' => $results]);
    }
}

