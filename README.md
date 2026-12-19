# Mail-Reacher for Laravel

[Mail-Reacher](https://mail-reacher.com/) is a transactional email service. This official Laravel mail transport lets you preview a real `Mailable` without contacting a recipient, then deliver through your email provider using the same Blade views and Laravel mail code.

[Try Mail-Reacher in simulation mode](https://mail-reacher.com/register?intent=simulation&utm_source=partner&utm_medium=referral&utm_campaign=laravel_readme) · [Laravel setup](https://mail-reacher.com/docs#sdk-laravel) · [Packagist](https://packagist.org/packages/codiblenet/laravel-mail-reacher)

## Preview a Mailable without delivering it

Send a welcome email from Laravel Tinker and inspect the rendered HTML in Mail-Reacher. The example leaves your default mailer unchanged and uses no sending quota. You don't need a sending domain or SMTP credentials.

**Before you send**, open your Mail-Reacher project and choose an active environment **with no provider assigned**. Under **API keys**, create a key for that environment with the `emails:send` permission.

> Assigning a provider enables real delivery, even for an environment named “Test”. Keep your preview environment disconnected and use sample data.

### 1. Install the transport

The `main` branch supports Laravel 12.77+ on PHP 8.2+ and Laravel 13.46+ on PHP 8.3+. Use the latest security patch for your [Laravel release](https://laravel.com/docs/13.x/releases#support-policy).

```bash
composer require codiblenet/laravel-mail-reacher
```

Laravel discovers the service provider automatically. Add this entry inside the existing `mailers` array in `config/mail.php`.

```php
'mailreacher' => [
    'transport' => 'mailreacher',
],
```

In your local `.env`, replace the placeholder with your key. Keep it out of version control.

```dotenv
MAILREACHER_API_KEY=your_simulation_environment_key
```

### 2. Send a sample from Tinker

```bash
php artisan config:clear
php artisan tinker
```

Paste this into Tinker. It uses Laravel's built-in `Mailable`, so there's no class or view to create.

```php
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

Mail::mailer('mailreacher')->to('ada@example.com')->send(
    (new Mailable())
        ->from('hello@example.com', 'Sunday Post')
        ->subject('Welcome to Sunday Post')
        ->html('<h1>Welcome, Ada!</h1><p>Your first issue arrives on Sunday.</p>')
);
```

### 3. Check the preview

Open **Email previews** in the same Mail-Reacher project and select **Welcome to Sunday Post**. Check the recipient (`ada@example.com`) and the rendered greeting. The `simulated` status means Mail-Reacher recorded the message without delivering it to a mailbox.

![Mail-Reacher showing the simulated welcome email to ada@example.com, with the greeting “Welcome, Ada!”](docs/laravel-mail-preview.png)

For an automated safeguard, use the [send API with `expected_mode` set to `simulation`](https://mail-reacher.com/docs#quickstart). It rejects the request if a provider is assigned. The Laravel transport does not set this option.

## Use your existing mailables

To use Mail-Reacher by default for `Mail::to(...)` and mail notifications, keep `MAILREACHER_API_KEY` and add these settings to `.env`.

```dotenv
MAIL_MAILER=mailreacher
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="Sunday Post"
```

For live delivery, [connect a provider](https://mail-reacher.com/docs#providers) to a **separate production environment**. Use its API key and a sender address authorized by your provider. Refresh cached configuration and restart long-running queue workers after changing mail settings.

## What gets sent

The transport forwards To, Cc, Bcc, the first From and Reply-To addresses, the subject, HTML and optional plain text. The API requires an HTML body when using this transport. Attachments and custom headers are not forwarded.

For direct API access, resolve `app(\MailReacher\Client::class)` from the Laravel container. The [PHP SDK](https://github.com/CodibleNet/mail-reacher-php) uses the same API key.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| `Mailer [mailreacher] is not defined.` | Check the entry in `config/mail.php`, clear cached configuration and reopen Tinker. |
| No preview appears | Check the project and environment associated with the key. `Mail::fake()` intercepts messages before the transport runs. |
| A production message is marked `simulated` | Check the production key and provider assignment. Keep the preview environment disconnected. |

To customize the package configuration, run `php artisan vendor:publish --tag=mailreacher-config`.

## Contributing

Run the tests from a clone of this repository.

```bash
composer install
composer audit
composer test
```

[Report an issue](https://github.com/CodibleNet/laravel-mail-reacher/issues) with your PHP, Laravel and package versions. Remove keys, recipient addresses and private message content from examples.

Released under the MIT license.
