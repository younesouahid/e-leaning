<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class ResetPasswordNotification extends Notification
{
    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(' Reset Your Password') // Your custom subject
            ->greeting('Hello '.$notifiable->name.',') // Optional greeting
            ->line('We received a request to reset your password.')
            ->action('Reset Password', url(route('password.reset', ['token' => $this->token, 'email' => $notifiable->email], false)))
            ->line('This password reset link will expire in '.config('auth.passwords.'.config('auth.defaults.passwords').'.expire').' minutes.')
            ->line('If you did not request a password reset, no further action is required.')
            ->salutation('Regards, LEARNIFY'); // Optional
    }
}