<?php

namespace Lab404\LaravelMailjetSms\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Lab404\LaravelMailjetSms\Exceptions\MailjetSmsException;
use Lab404\LaravelMailjetSms\MailjetSms;

class MailjetSmsTest extends TestCase
{
    public function test_it_is_resolvable_from_the_container(): void
    {
        $this->assertInstanceOf(MailjetSms::class, app('mailjetsms'));
        $this->assertSame(app('mailjetsms'), app(MailjetSms::class));
    }

    public function test_it_sends_an_sms(): void
    {
        Http::fake([
            'api.mailjet.com/*' => Http::response(['MessageId' => 'abc', 'Status' => ['Code' => 2, 'Name' => 'sent']]),
        ]);

        $response = app('mailjetsms')->send('Hello', '+33610203040');

        $this->assertSame('abc', $response->json('MessageId'));

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.mailjet.com/v4/sms-send'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $request->isJson()
                && $request['Text'] === 'Hello'
                && $request['To'] === '+33610203040'
                && $request['From'] === 'MYAPP';
        });
    }

    public function test_from_can_be_overridden(): void
    {
        Http::fake();

        app('mailjetsms')->send('Hello', '+33610203040', 'OTHER');

        Http::assertSent(fn (Request $request) => $request['From'] === 'OTHER');
    }

    public function test_it_throws_on_api_error(): void
    {
        Http::fake([
            '*' => Http::response(['ErrorMessage' => 'Invalid token'], 401),
        ]);

        $this->expectException(MailjetSmsException::class);
        $this->expectExceptionMessage('Invalid token');

        app('mailjetsms')->send('Hello', '+33610203040');
    }

    public function test_it_throws_when_token_is_missing(): void
    {
        config()->set('mailjetsms.token', null);
        $this->app->forgetInstance(MailjetSms::class);
        Http::fake();

        $this->expectException(MailjetSmsException::class);

        app(MailjetSms::class)->send('Hello', '+33610203040');
    }
}
