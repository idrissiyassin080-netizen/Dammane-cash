<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MoneyReceived extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $sender_name;
    protected $amount;
    public function __construct($sender_name, $amount)
    {
        $this->sender_name = $sender_name;
        $this->amount = $amount;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Vous avez reçu un nouveau montant !',
            'message' => "{$this->sender_name} vous a envoyé un montant de {$this->amount} MAD.",
            'icon' => 'fas fa-arrow-down',
            'amount' => $this->amount
        ];
    }
}
