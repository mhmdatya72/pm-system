<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Task $task
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Task Assigned: '.$this->task->title)
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('You have been assigned a new task.')
            ->line('Task: '.$this->task->title)
            ->line('Project: '.$this->task->project->title)
            ->line('Status: '.ucfirst(str_replace(['_', '-'], ' ', $this->task->status)))
            ->when($this->task->due_date, function ($mail) {
                return $mail->line('Due Date: '.$this->task->due_date->format('Y-m-d'));
            })
            ->action('View Task', url('/tasks/'.$this->task->id))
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
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'project_title' => $this->task->project->title,
            'status' => $this->task->status,
        ];
    }
}
