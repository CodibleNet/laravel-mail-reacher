<?php

namespace MailReacher\Laravel\Tests;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use MailReacher\Client;
use MailReacher\Laravel\MailReacherServiceProvider;
use MailReacher\Laravel\Tests\Support\FakeMailReacherClient;
use Orchestra\Testbench\TestCase;

class MailReacherMailerTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [MailReacherServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('mail.default', 'array');
        $app['config']->set('mail.mailers.mailreacher', ['transport' => 'mailreacher']);
    }

    public function test_named_mailer_sends_a_mailable_without_changing_the_default_mailer(): void
    {
        self::assertInstanceOf(Client::class, $this->app->make(Client::class));
        $client = new FakeMailReacherClient();
        $this->app->instance(Client::class, $client);

        $html = '<h1>Welcome, Ada!</h1><p>Your first issue arrives on Sunday.</p>';
        Mail::mailer('mailreacher')->to('ada@example.com')->send(
            (new Mailable())
                ->from('hello@example.com', 'Sunday Post')
                ->subject('Welcome to Sunday Post')
                ->html($html)
        );

        $payload = $client->lastPayload();
        self::assertNotNull($payload);
        self::assertSame('ada@example.com', $payload['to'][0]->email);
        self::assertSame('Welcome to Sunday Post', $payload['subject']);
        self::assertSame($html, $payload['html']);
        self::assertSame(Mail::mailer('array'), Mail::mailer());
    }
}
