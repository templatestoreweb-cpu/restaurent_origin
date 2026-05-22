<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature   = 'mail:test {to? : Email address to send test to}';
    protected $description = 'Test SMTP mail configuration by sending a test email';

    public function handle(): int
    {
        $this->info('');
        $this->info('=== Mail Configuration Test ===');
        $this->info('');

        // Show current config
        $this->table(['Setting', 'Value'], [
            ['MAIL_MAILER',       config('mail.default')],
            ['MAIL_HOST',         config('mail.mailers.smtp.host')],
            ['MAIL_PORT',         config('mail.mailers.smtp.port')],
            ['MAIL_USERNAME',     config('mail.mailers.smtp.username') ?: '(empty)'],
            ['MAIL_PASSWORD',     config('mail.mailers.smtp.password') ? str_repeat('*', 8) . ' (set)' : '(EMPTY - NOT SET!)'],
            ['MAIL_ENCRYPTION',   config('mail.mailers.smtp.encryption')],
            ['MAIL_FROM_ADDRESS', config('mail.from.address')],
            ['MAIL_FROM_NAME',    config('mail.from.name')],
        ]);

        $to = $this->argument('to') ?: config('mail.from.address');

        if (! $to) {
            $this->error('No recipient address. Pass one: php artisan mail:test your@email.com');
            return 1;
        }

        $this->info("Sending test email to: {$to}");
        $this->info('Please wait...');

        try {
            Mail::raw(
                "This is a test email from your restaurant admin panel.\n\n"
              . "If you received this, your Gmail SMTP is configured correctly!\n\n"
              . "Sent at: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($to) {
                    $message->to($to)
                            ->subject('✅ Mail Test — ' . config('app.name'));
                }
            );

            $this->info('');
            $this->info('✅ SUCCESS! Test email sent to: ' . $to);
            $this->info('Check your inbox (and spam folder).');
            $this->info('');
            return 0;

        } catch (\Symfony\Component\Mailer\Exception\TransportException $e) {
            $this->error('');
            $this->error('❌ SMTP Transport Error:');
            $this->error($e->getMessage());
            $this->error('');
            $this->warn('Common fixes:');
            $this->warn('  1. Make sure MAIL_PASSWORD is your Gmail APP PASSWORD, not your login password.');
            $this->warn('     Generate one at: https://myaccount.google.com/apppasswords');
            $this->warn('  2. Make sure 2-Step Verification is ON for your Google account.');
            $this->warn('  3. Wrap the password in quotes in .env if it contains spaces:');
            $this->warn('     MAIL_PASSWORD="xxxx xxxx xxxx xxxx"');
            $this->warn('  4. Run: php artisan config:clear');
            $this->error('');
            return 1;

        } catch (\Exception $e) {
            $this->error('');
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('Class: ' . get_class($e));
            $this->error('');
            return 1;
        }
    }
}
