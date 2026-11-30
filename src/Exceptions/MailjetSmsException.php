<?php

namespace Lab404\LaravelMailjetSms\Exceptions;

use Illuminate\Http\Client\Response;
use RuntimeException;

class MailjetSmsException extends RuntimeException
{
    public ?Response $response = null;

    public static function missingConfiguration(string $key): self
    {
        return new self("Mailjet SMS is not configured: missing {$key}.");
    }

    public static function requestFailed(Response $response): self
    {
        $reason = $response->json('ErrorMessage')
            ?? $response->json('Status.Description')
            ?? $response->reason();

        $exception = new self(
            sprintf('Mailjet SMS request failed with HTTP %d: %s', $response->status(), $reason),
            $response->status(),
        );
        $exception->response = $response;

        return $exception;
    }
}
