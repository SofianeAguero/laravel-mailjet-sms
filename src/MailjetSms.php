<?php

namespace Lab404\LaravelMailjetSms;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Response;
use Lab404\LaravelMailjetSms\Exceptions\MailjetSmsException;

class MailjetSms
{
    /**
     * @param  array{endpoint?: string, token?: ?string, from?: ?string, timeout?: int}  $config
     */
    public function __construct(
        protected HttpFactory $http,
        protected array $config = [],
    ) {
    }

    /**
     * Send an SMS through the Mailjet SMS API.
     *
     * @throws MailjetSmsException when the configuration is incomplete or Mailjet rejects the request
     */
    public function send(string $message, string $to, ?string $from = null): Response
    {
        $token = $this->config['token'] ?? null;
        $from = $from ?? ($this->config['from'] ?? null);

        if (blank($token)) {
            throw MailjetSmsException::missingConfiguration('token (MAILJETSMS_TOKEN)');
        }

        if (blank($from)) {
            throw MailjetSmsException::missingConfiguration('from (MAILJETSMS_FROM)');
        }

        $response = $this->http
            ->withToken($token)
            ->withUserAgent('LaravelMailjetSms/3.0')
            ->acceptJson()
            ->asJson()
            ->connectTimeout(3)
            ->timeout($this->config['timeout'] ?? 5)
            ->withoutRedirecting()
            ->post($this->config['endpoint'] ?? 'https://api.mailjet.com/v4/sms-send', [
                'Text' => $message,
                'From' => $from,
                'To' => $to,
            ]);

        if ($response->failed()) {
            throw MailjetSmsException::requestFailed($response);
        }

        return $response;
    }
}
