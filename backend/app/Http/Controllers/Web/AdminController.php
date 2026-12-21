<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FeedbackMessage;
use App\Models\Membership;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public const FEEDBACK_PER_PAGE = 10;

    public const PHOTOS_PER_PAGE = 12;

    public const STATUSES = ['new' => false, 'processed' => true];

    public function index(Request $request): View
    {
        $status = $request->query('status');

        if (! array_key_exists((string) $status, self::STATUSES)) {
            $status = null;
        }

        $messages = FeedbackMessage::with('user')
            ->when($status, fn ($query) => $query->where('is_processed', self::STATUSES[$status]))
            ->latest()
            ->paginate(self::FEEDBACK_PER_PAGE)
            ->withQueryString();

        return view('admin.index', [
            'stats' => $this->stats(),
            'messages' => $messages,
            'status' => $status,
        ]);
    }

    public function updateFeedback(FeedbackMessage $message): RedirectResponse
    {
        $message->update(['is_processed' => ! $message->is_processed]);

        return back()->with('status', $message->is_processed
            ? 'Заявка №'.$message->id.' отмечена как обработанная.'
            : 'Заявка №'.$message->id.' снова в новых.');
    }

    public function destroyFeedback(FeedbackMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', 'Заявка №'.$message->id.' удалена.');
    }

    public function memberships(Request $request): View
    {
        $status = $request->query('status');

        if (! array_key_exists((string) $status, Membership::STATUSES)) {
            $status = null;
        }

        $memberships = Membership::with(['user', 'plan'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(self::FEEDBACK_PER_PAGE)
            ->withQueryString();

        return view('admin.memberships', [
            'stats' => $this->stats(),
            'memberships' => $memberships,
            'status' => $status,
        ]);
    }

    public function payMembership(Membership $membership): RedirectResponse
    {
        abort_unless($membership->isPending(), 403, 'Отметить оплату можно только у абонемента, который ждёт оплаты.');

        $membership->update(['status' => Membership::ACTIVE, 'paid_at' => now()]);

        return back()->with('status', 'Абонемент №'.$membership->id.' оплачен и активирован.');
    }

    public function cancelMembership(Membership $membership): RedirectResponse
    {
        $membership->update(['status' => Membership::CANCELLED]);

        return back()->with('status', 'Абонемент №'.$membership->id.' отменён.');
    }

    public function photos(): View
    {
        return view('admin.photos', [
            'stats' => $this->stats(),
            'photos' => Photo::with('user')->latest()->paginate(self::PHOTOS_PER_PAGE),
        ]);
    }

    public function destroyPhoto(Photo $photo): RedirectResponse
    {
        $photo->deleteWithImage();

        return back()->with('status', 'Фото «'.$photo->title.'» удалено.');
    }

    private function stats(): array
    {
        return [
            'Новых заявок' => FeedbackMessage::where('is_processed', false)->count(),
            'Абонементов ждут оплаты' => Membership::where('status', Membership::PENDING)->notFinished()->count(),
            'Действующих абонементов' => Membership::where('status', Membership::ACTIVE)->notFinished()->count(),
            'Пользователей' => User::count(),
        ];
    }
}
