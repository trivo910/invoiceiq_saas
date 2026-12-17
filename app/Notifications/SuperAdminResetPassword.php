<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class SuperAdminResetPassword extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $path = route('superadmin.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);

        return (new MailMessage)
            ->subject('Reset your InvoiceIQ super-admin password')
            ->line('We received a password reset request for your InvoiceIQ platform administrator account.')
            ->action('Reset password', rtrim(config('app.url'), '/').$path)
            ->line('This link expires in '.config('auth.passwords.super_admins.expire').' minutes.')
            ->line('If you did not request a password reset, you can ignore this email.');
    }
}
