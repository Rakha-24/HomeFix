<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessage;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function create()
    {
        return view('pages.contact.index');
    }

    public function store(StoreContactMessage $request)
    {
        ContactMessage::create($request->validated());

        return redirect()
            ->route('contact')
            ->with('status', 'success')
            ->with('statusMessage', 'Thank you, your message has been sent. Our team will get back to you shortly.');
    }
}
