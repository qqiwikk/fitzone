<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'current' => $user->memberships()->with('plan')
                ->where('status', Membership::ACTIVE)
                ->notFinished()
                ->orderBy('starts_on')
                ->first(),
            'pending' => $user->pendingMembership()?->load('plan'),
            'history' => $user->memberships()->with('plan')->latest()->get(),
            'messages' => $user->feedbackMessages()->latest()->paginate(5, pageName: 'messages'),
            'photos' => $user->photos()->latest()->paginate(6, pageName: 'photos'),
        ]);
    }
}
