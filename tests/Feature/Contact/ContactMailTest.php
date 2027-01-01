<?php

declare(strict_types=1);

use App\Mail\ContactInquiry;
use App\Models\Contact;
use Illuminate\Mail\MailManager;
use Illuminate\Mail\PendingMail;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Mail::fake();

    $this->mailData = [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'subject' => 'Test Subject',
        'message' => 'This is a test message.',
    ];
});

test('it stores a contact inquiry', function () {
    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    $this->assertDatabaseHas('contacts', [
        'name' => $this->mailData['name'],
        'email' => $this->mailData['email'],
        'subject' => $this->mailData['subject'],
        'message' => $this->mailData['message'],
    ]);
});

test('it queues a contact inquiry mail', function () {
    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    Mail::assertQueued(ContactInquiry::class, 1);
});

test('it queues the contact inquiry mail to the configured email address', function () {
    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    Mail::assertQueued(ContactInquiry::class, function ($mail) {
        return $mail->hasTo(config('mail.from.address'));
    });
});

test('it returns with a success message after submitting a contact inquiry', function () {
    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    $response->assertSessionHas('messages', [
        'type' => 'success',
        'message' => 'Your message has been received successfully!',
    ]);
});

test('it allows authenticated users to submit a contact inquiry', function () {
    $user = createTestUser();

    $response = $this->actingAs($user)
        ->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    $this->assertDatabaseHas('contacts', $this->mailData);

    Mail::assertQueued(ContactInquiry::class);
});

test('it requires a name', function () {
    $response = $this->post(route('contact.store'), [
        'email' => $this->mailData['email'],
        'subject' => $this->mailData['subject'],
        'message' => $this->mailData['message'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors('name');
});

test('it requires an email address', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
        'subject' => $this->mailData['subject'],
        'message' => $this->mailData['message'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors('email');
});

test('it requires a valid email address', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
        'subject' => $this->mailData['subject'],
        'message' => $this->mailData['message'],
        'email' => 'invalid-email',
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors('email');
});

test('it requires a subject', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
        'email' => $this->mailData['email'],
        'message' => $this->mailData['message'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors('subject');
});

test('it requires a message', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
        'email' => $this->mailData['email'],
        'subject' => $this->mailData['subject'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors('message');
});

test('it has the correct email subject', function () {
    $contact = Contact::create($this->mailData);

    $mail = new ContactInquiry($contact);

    $mail->assertHasSubject('Contact Inquiry');
});

test('it does not store a contact inquiry when validation fails', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors(['email', 'subject', 'message']);

    $this->assertDatabaseCount('contacts', 0);
});

test('it does not queue a contact inquiry mail when validation fails', function () {
    $response = $this->post(route('contact.store'), [
        'name' => $this->mailData['name'],
    ]);

    $response->assertRedirect()
        ->assertSessionHasErrors(['email', 'subject', 'message']);

    Mail::assertNothingQueued();
});

test('it does not queue a contact inquiry mail when contact creation fails', function () {
    Contact::creating(function () {
        throw new RuntimeException('Simulated contact creation failure');
    });

    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertInternalServerError();

    Mail::assertNothingQueued();

    $this->assertDatabaseCount('contacts', 0);
});

test('it rolls back contact creation when mail queueing fails', function () {
    $pendingMail = Mockery::mock(PendingMail::class);

    $pendingMail->shouldReceive('send')
        ->once()
        ->with(Mockery::type(ContactInquiry::class))
        ->andReturnUsing(function (ContactInquiry $mail) {
            $this->assertDatabaseHas('contacts', [
                'id' => $mail->contact->id,
            ]);

            throw new RuntimeException('Simulated mail queueing failure');
        });

    Mail::shouldReceive('to')
        ->once()
        ->with(config('mail.from.address'))
        ->andReturn($pendingMail);

    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertInternalServerError();

    $this->assertDatabaseCount('contacts', 0);
});

test('it uses the contacts queue', function () {
    Mail::swap(new MailManager(app()));

    Queue::fake();

    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    Queue::assertPushedOn(
        'contacts',
        SendQueuedMailable::class,
        function (SendQueuedMailable $job) {
            return $job->mailable instanceof ContactInquiry;
        }
    );
});

test('it queues the contact inquiry mail with the correct contact details', function () {
    $response = $this->post(route('contact.store'), $this->mailData);

    $response->assertOk();

    $contact = Contact::query()->sole();

    Mail::assertQueued(ContactInquiry::class, function (ContactInquiry $mail) use ($contact) {
        return $mail->contact->is($contact);
    });
});

test('it renders the contact inquiry mail with the correct contact details', function () {
    $contact = Contact::create($this->mailData);

    $mail = new ContactInquiry($contact);

    $mail->assertSeeInHtml($contact->name);
    $mail->assertSeeInHtml($contact->email);
    $mail->assertSeeInHtml($contact->subject);
    $mail->assertSeeInHtml($contact->message);
});
