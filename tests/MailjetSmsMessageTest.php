<?php

namespace Lab404\LaravelMailjetSms\Tests;

use Lab404\LaravelMailjetSms\MailjetSmsMessage;

class MailjetSmsMessageTest extends TestCase
{
    public function test_it_uses_the_configured_sender_by_default(): void
    {
        $this->assertSame('MYAPP', (new MailjetSmsMessage('Hi'))->getFrom());
    }

    public function test_fluent_setters(): void
    {
        $message = MailjetSmsMessage::create()
            ->message('Hello')
            ->to('+33610203040')
            ->from('SENDER');

        $this->assertSame('Hello', $message->getMessage());
        $this->assertSame('+33610203040', $message->getTo());
        $this->assertSame('SENDER', $message->getFrom());
    }

    public function test_magic_properties_are_kept_for_backward_compatibility(): void
    {
        $message = new MailjetSmsMessage('Hello', '+33610203040');

        $this->assertSame('Hello', $message->message);
        $this->assertSame('+33610203040', $message->to);
        $this->assertSame('MYAPP', $message->from);
    }

    public function test_non_gsm_characters_are_replaced_when_unicode_is_disabled(): void
    {
        $message = (new MailjetSmsMessage('Café 😀'))->unicode(false);

        $this->assertSame("Caf\x05 ?", $message->getMessage());
    }
}
