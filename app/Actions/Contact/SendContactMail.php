<?php

declare(strict_types=1);

namespace App\Actions\Contact;

use App\Mail\ContactInquiry;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

final class SendContactMail
{
    public function handle(array $data): void
    {
        DB::transaction(function () use ($data) {
            $contact = Contact::create($data);

            Mail::to(config('mail.from.address'))
                ->send(new ContactInquiry($contact));
        });
    }
}
