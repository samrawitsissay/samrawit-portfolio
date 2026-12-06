<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Save the message first.
        $contactMessage = ContactMessage::create($validated);

        // Attempt email delivery without losing the saved message.
        try {
            Mail::to('samrawitsissayg.michael@gmail.com')
                ->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $exception) {
            Log::error('Contact notification email failed.', [
                'contact_message_id' => $contactMessage->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Thank you! Your message has been received.');
    }
}
