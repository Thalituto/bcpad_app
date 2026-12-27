<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Message;

class MessageObserver
{
    public function created(Message $message): void
    {
        Activity::log('message.received', "Nouveau message de contact de {$message->name}", $message);
    }

    public function updated(Message $message): void
    {
        if (! $message->wasChanged('read_at')) {
            return;
        }

        $action = $message->read_at === null ? 'message.unread' : 'message.read';
        $label = $message->read_at === null ? 'marqué comme non lu' : 'lu';

        Activity::log($action, "Message {$label} : ".($message->subject ?: 'sans objet'), $message);
    }

    public function deleted(Message $message): void
    {
        Activity::log('message.deleted', 'Message supprimé : '.($message->subject ?: 'sans objet'), $message);
    }
}
