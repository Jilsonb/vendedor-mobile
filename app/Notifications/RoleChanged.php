<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RoleChanged extends Notification
{
    use Queueable;

    protected $newRole;

    public function __construct(string $newRole)
    {
        $this->newRole = $newRole;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $roleLabel = ucfirst($this->newRole);

        return (new MailMessage)
                    ->subject("A sua conta foi atualizada para: {$roleLabel}")
                    ->greeting('Olá ' . ($notifiable->name ?? ''))
                    ->line("A sua conta foi atualizada e agora tem o papel de \"{$roleLabel}\" no sistema.")
                    ->line('Poderá agora aceder às novas funcionalidades disponíveis para este papel.')
                    ->action('Entrar na conta', url('/'))
                    ->line('Se não solicitou esta atualização, contacte o suporte imediatamente.');
    }
}
