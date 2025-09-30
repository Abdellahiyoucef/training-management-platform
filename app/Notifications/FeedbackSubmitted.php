<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class FeedbackSubmitted extends Notification
{
    public $feedback;

    public function __construct($feedback)
    {
        $this->feedback = $feedback;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // notification par mail et base de données
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouveau feedback reçu')
            ->line('Un participant a soumis un feedback pour la formation : ' . $this->feedback->planning->formation->nom_formation)
            ->line('Nom : ' . $this->feedback->nom_participant)
            ->line('Commentaire : ' . $this->feedback->commentaire)
            ->action('Voir le feedback', url('/feedbacks'))
            ->line('Merci.');
    }

    public function toArray($notifiable)
    {
        return [
            'formation' => $this->feedback->planning->formation->nom_formation,
            'participant' => $this->feedback->nom_participant,
            'commentaire' => $this->feedback->commentaire,
        ];
    }
}
