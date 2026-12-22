<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

/**
 * Email verifikasi alamat email saat registrasi. Akun baru belum bisa
 * masuk sebelum tautan ini diklik, jadi email asal/tidak aktif tidak
 * bisa dipakai membuat akun.
 */
class VerifyEmailNotification extends Notification
{
    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $notifiable->getKey(), 'hash' => sha1($notifiable->email)]
        );

        return (new MailMessage)
            ->subject('Verifikasi Email RuangCloud')
            ->view('emails.verify-email', [
                'name' => $notifiable->name,
                'url'  => $url,
            ]);
    }
}
