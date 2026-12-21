<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeedbackRequest;
use App\Models\FeedbackMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(Request $request): View
    {
        return view('pages.contacts', [
            'subjects' => FeedbackMessage::SUBJECTS,
            'selected' => old('subject', $request->query('subject')),
        ]);
    }

    public function store(StoreFeedbackRequest $request): RedirectResponse
    {
        FeedbackMessage::create([
            ...$request->safe()->except('agreement'),
            'user_id' => $request->user()?->id,
        ]);

        return redirect()->route('contacts')
            ->with('status', 'Спасибо! Заявка отправлена, администратор свяжется с вами в течение дня.');
    }
}
