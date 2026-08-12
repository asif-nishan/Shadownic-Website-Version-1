<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // NOTE: Wire this up to a Mailable / notification or a database
        // table (e.g. a "contact_messages" model) once you're ready to
        // persist and act on incoming inquiries.

        return redirect()
            ->route('contact.index')
            ->with('success', 'Thank you, '.$validated['name'].'. Your message has been received and our team will get back to you shortly.');
    }
}
