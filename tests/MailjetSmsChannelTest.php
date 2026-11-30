<?php

namespace Lab404\LaravelMailjetSms\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Lab404\LaravelMailjetSms\MailjetSmsChannel;
use Lab404\LaravelMailjetSms\MailjetSmsMessage;

class MailjetSmsChannelTest extends TestCase
{
    public function test_it_sends_a_notification(): void
    {
        Http::fake();

        (new TestUser('+33600000000'))->notify(new TestNotification('Coucou', '+33611111111'));

        Http::assertSent(fn (Request $request) => $request['Text'] === 'Coucou'
            && $request['To'] === '+33611111111'
            && $request['From'] === 'MYAPP');
    }

    public function test_it_falls_back_to_the_notifiable_route(): void
    {
        Http::fake();

        (new TestUser('+33600000000'))->notify(new TestNotification('Coucou'));

        Http::assertSent(fn (Request $request) => $request['To'] === '+33600000000');
    }

    public function test_it_supports_on_demand_notifications(): void
    {
        Http::fake();

        NotificationFacade::route(MailjetSmsChannel::class, '+33622222222')
            ->notify(new TestNotification('Coucou'));

        Http::assertSent(fn (Request $request) => $request['To'] === '+33622222222');
    }

    public function test_it_skips_when_there_is_no_recipient(): void
    {
        Http::fake();

        (new AnonymousNotifiable())->notify(new TestNotification('Coucou'));

        Http::assertNothingSent();
    }
}

class TestUser
{
    use Notifiable;

    public function __construct(public string $phone)
    {
    }

    public function routeNotificationForMailjetSms(): string
    {
        return $this->phone;
    }
}

class TestNotification extends Notification
{
    public function __construct(private string $text, private string $to = '')
    {
    }

    public function via(object $notifiable): array
    {
        return [MailjetSmsChannel::class];
    }

    public function toMailjetSms(object $notifiable): MailjetSmsMessage
    {
        return new MailjetSmsMessage($this->text, $this->to);
    }
}
