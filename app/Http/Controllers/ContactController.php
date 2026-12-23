<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $contact = ContactMessage::create($request->safe()->except('website'));

        $this->notify($contact);

        return redirect()->to(url()->previous().'#contact-form')
            ->with('contact_sent', 'Thank you! Your message has been received, our team will get back to you shortly.');
    }

    /**
     * The message is already saved, so a mail server problem must not show the visitor an error.
     */
    private function notify(ContactMessage $contact): void
    {
        $recipient = $contact->recipient();

        if (blank($recipient)) {
            return;
        }

        try {
            Mail::to($recipient)->send(new ContactRequest($contact));
        } catch (Throwable $exception) {
            report($exception);

            return;
        }

        // The "log" mailer only writes to a file: nothing has really been sent.
        if (config('mail.default') !== 'log') {
            $contact->update(['sent_to' => $recipient, 'sent_at' => now()]);
        }
    }
}
