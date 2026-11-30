<?php

namespace Lab404\LaravelMailjetSms;

/**
 * @property-read string $message
 * @property-read string $to
 * @property-read string|null $from
 */
class MailjetSmsMessage
{
    protected ?string $from;

    protected bool $unicode = true;

    public function __construct(
        protected string $message = '',
        protected string $to = '',
    ) {
        $this->from = config('mailjetsms.from');
    }

    public static function create(string $message = '', string $to = ''): static
    {
        return new static($message, $to);
    }

    public function message(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function from(string $from): static
    {
        $this->from = $from;

        return $this;
    }

    public function to(string $to): static
    {
        $this->to = $to;

        return $this;
    }

    public function unicode(bool $unicode = true): static
    {
        $this->unicode = $unicode;

        return $this;
    }

    public function getMessage(): string
    {
        return $this->unicode ? $this->message : $this->messageToGsmFormat($this->message);
    }

    public function getTo(): string
    {
        return $this->to;
    }

    public function getFrom(): ?string
    {
        return $this->from;
    }

    /**
     * Kept for backward compatibility with 2.x ($message->message, ->to, ->from).
     */
    public function __get(string $name): mixed
    {
        return match ($name) {
            'message' => $this->getMessage(),
            'to' => $this->getTo(),
            'from' => $this->getFrom(),
            default => throw new \InvalidArgumentException("Undefined property [{$name}]."),
        };
    }

    protected function messageToGsmFormat(string $message, string $replace = '?'): string
    {
        $dict = [
            '@' => "\x00",
            '£' => "\x01",
            '$' => "\x02",
            '¥' => "\x03",
            'è' => "\x04",
            'é' => "\x05",
            'ù' => "\x06",
            'ì' => "\x07",
            'ò' => "\x08",
            'Ç' => "\x09",
            'Ø' => "\x0B",
            'ø' => "\x0C",
            'Å' => "\x0E",
            'å' => "\x0F",
            'Δ' => "\x10",
            '_' => "\x11",
            'Φ' => "\x12",
            'Γ' => "\x13",
            'Λ' => "\x14",
            'Ω' => "\x15",
            'Π' => "\x16",
            'Ψ' => "\x17",
            'Σ' => "\x18",
            'Θ' => "\x19",
            'Ξ' => "\x1A",
            'Æ' => "\x1C",
            'æ' => "\x1D",
            'ß' => "\x1E",
            'É' => "\x1F",
            'Ä' => "\x5B",
            'Ö' => "\x5C",
            'Ñ' => "\x5D",
            'Ü' => "\x5E",
            '§' => "\x5F",
            '¿' => "\x60",
            'ä' => "\x7B",
            'ö' => "\x7C",
            'ñ' => "\x7D",
            'ü' => "\x7E",
            'à' => "\x7F",
            '^' => "\x1B\x14",
            '{' => "\x1B\x28",
            '}' => "\x1B\x29",
            '\\' => "\x1B\x2F",
            '[' => "\x1B\x3C",
            '~' => "\x1B\x3D",
            ']' => "\x1B\x3E",
            '|' => "\x1B\x40",
            '€' => "\x1B\x65"
        ];

        $converted = strtr($message, $dict);

        return preg_replace('/([\\xC0-\\xDF].)|([\\xE0-\\xEF]..)|([\\xF0-\\xFF]...)/m', $replace, $converted);
    }
}
