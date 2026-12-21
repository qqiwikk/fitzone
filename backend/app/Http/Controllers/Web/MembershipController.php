<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMembershipRequest;
use App\Models\Membership;
use App\Models\Plan;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(): View
    {
        return view('pages.prices', ['plans' => Plan::orderBy('sort')->get()]);
    }

    public function create(Request $request, Plan $plan): View
    {
        $user = $request->user();
        $earliest = $user->nextMembershipStart();

        return view('memberships.create', [
            'plan' => $plan,
            'pending' => $user->pendingMembership(),
            'earliest' => $earliest,
            'latest' => $earliest->addDays(StoreMembershipRequest::MAX_DELAY_DAYS),
        ]);
    }

    public function store(StoreMembershipRequest $request, Plan $plan): RedirectResponse
    {
        if ($request->user()->pendingMembership()) {
            return redirect()->route('dashboard')
                ->withErrors(['membership' => 'Сначала оплатите или отмените абонемент, который уже ждёт оплаты.']);
        }

        $startsOn = CarbonImmutable::parse($request->validated('starts_on'));

        $request->user()->memberships()->create([
            'plan_id' => $plan->id,
            'price' => $plan->price,
            'starts_on' => $startsOn,
            'ends_on' => $startsOn->addDays($plan->duration_days - 1),
            'status' => Membership::PENDING,
        ]);

        return redirect()->route('dashboard')->with('status',
            'Абонемент «'.$plan->name.'» оформлен. Оплатите '.$plan->price.' BYN на ресепшене, и администратор его активирует.');
    }

    public function destroy(Request $request, Membership $membership): RedirectResponse
    {
        abort_unless($membership->user_id === $request->user()->id, 403, 'Это не ваш абонемент.');
        abort_unless($membership->isPending(), 403, 'Отменить можно только неоплаченный абонемент.');

        $membership->update(['status' => Membership::CANCELLED]);

        return redirect()->route('dashboard')->with('status', 'Абонемент «'.$membership->plan->name.'» отменён.');
    }
}
