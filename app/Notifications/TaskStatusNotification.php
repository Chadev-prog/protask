<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Task;

class TaskStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $task;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Channels de la notification (ici database).
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Données stockées en base.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title'   => $this->task->title,
            'message' => $this->task->status === 'done'
                ? "Bravo 🎉 ! Vous avez terminé la tâche : {$this->task->title}"
                : "⚠️ La tâche '{$this->task->title}' est en retard",
            'type'    => $this->task->status === 'done' ? 'success' : 'warning',
        ];
    }

    /**
     * (Optionnel) Si un jour tu veux aussi envoyer un mail.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Mise à jour de tâche')
            ->line($this->toDatabase($notifiable)['message']);
    }
}
