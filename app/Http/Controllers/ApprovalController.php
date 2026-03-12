<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $regionId = $user->scope?->region_id;
        
        // Approvals are for users pending status changes
        $query = User::where('status', 'pending')
            ->with('roles');
        
        // AEM sees all pending users in their region
        if ($user->hasRole('aem') && $regionId) {
            $query->whereHas('scope', function ($q) use ($regionId) {
                $q->where('region_id', $regionId);
            });
        }
        
        $approvals = $query->paginate(15);
        return view('approvals.index', compact('approvals'));
    }

    public function show(string $id)
    {
        return view('approvals.show');
    }
}
