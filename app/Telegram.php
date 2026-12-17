<?php

declare(strict_types=1);

namespace Archive;

final readonly class Telegram implements Messenger
{
    public function __construct(#[\SensitiveParameter] private string $token)
    {
    }

    public function send(string $chatId, string $html): void
    {
        $this->call('sendMessage', ['chat_id' => $chatId, 'text' => $html, 'parse_mode' => 'HTML']);
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @return array<mixed>
     *
     * @throws MessageNotSent
     */
    public function call(string $method, array $parameters = []): array
    {
        $request = curl_init("https://api.telegram.org/bot{$this->token}/{$method}");
        curl_setopt_array($request, [
            CURLOPT_POSTFIELDS => json_encode($parameters, JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
        ]);
        $body = curl_exec($request);
        if (!is_string($body)) {
            // The error text of curl never contains the address, so the token stays out of the log.
            throw new MessageNotSent('Network: ' . curl_strerror(curl_errno($request)));
        }

        $answer = json_decode($body, true);
        if (!is_array($answer) || ($answer['ok'] ?? false) !== true) {
            $details = is_array($answer) ? $answer : [];
            $description = is_string($details['description'] ?? null) ? $details['description'] : 'unexpected answer';
            $wait = is_array($details['parameters'] ?? null) ? ($details['parameters']['retry_after'] ?? 0) : 0;
            throw new MessageNotSent("Telegram: {$description}", is_int($wait) ? $wait : 0);
        }

        return is_array($answer['result'] ?? null) ? $answer['result'] : [];
    }
}
