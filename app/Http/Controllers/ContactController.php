<?php

namespace App\Http\Controllers;

use App\Actions\Contact\SendContactMail;
use App\Http\Requests\ContactRequest;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contact/Index', [
            'contactEmail' => config('mail.from.address'),
        ]);
    }

    public function store(
        ContactRequest $request,
        SendContactMail $action
    ): void {
        $action->handle($request->validated());

        session()->flash('messages', [
            'type' => 'success',
            'message' => 'Your message has been received successfully!'
        ]);
    }
}
