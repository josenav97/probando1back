<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;

class CustomResetPassword extends Notification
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
    $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),   // usa el helper propio del modelo
        ]);

    return (new MailMessage)
        ->subject('Reset your Activit password')

        // Logo + frase motivadora
        ->line(new HtmlString('<div style="text-align: center; margin-bottom: 20px;">
            <img src="https://activit.me/images/logo.png" alt="Activit Logo" style="width:180px; margin-bottom: 8px;" />
            <div style="font-size: 15px; color: #7c7c7c; font-weight: 500;">
                Join or create activities with just one tap
            </div>
        </div>'))

        // Saludo
        ->greeting('Hi ' . $notifiable->fname . ' 👋')

        // Contenido del email
        ->line("We received a request to reset your password. Don't worry, it happens!")
        ->line("Tap the button below and choose a new password so you can keep exploring and joining exciting activities nearby:")
        ->action('Reset Password', $resetUrl)
        ->line("This link will expire in 60 minutes. If you didn't request this, just ignore it. No worries!")
        ->salutation('See you soon on Activit!');
}


}