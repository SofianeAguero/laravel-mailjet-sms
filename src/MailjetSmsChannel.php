<?php

namespace Lab404\LaravelMailjetSms;

use Illuminate\Http\Client\Response;
use Illuminate\Notifications\Notification;
use Lab404\LaravelMailjetSms\Exceptions\MailjetSmsException;

class MailjetSmsChannel
{
    public function __construct(protected MailjetSms $client)
    {
    }

    /**
     * @throws MailjetSmsException
     */
    public function send(object $notifiable, Notification $notification): ?Response
    {
        $message = $notification->toMailjetSms($notifiable);

        if (is_string($message)) {
            $message = new MailjetSmsMessage($message);
        }

        $to = $message->getTo() ?: $this->routeFor($notifiable, $notification);

        if (blank($to)) {
            return null;
        }

        return $this->client->send($message->getMessage(), $to, $message->getFrom());
    }

    protected function routeFor(object $notifiable, Notification $notification): ?string
    {
        if (method_exists($notifiable, 'routeNotificationFor')) {
            return $notifiable->routeNotificationFor('mailjetSms', $notification)
                ?? $notifiable->routeNotificationFor(self::class, $notification);
        }

        return null;
    }
}
