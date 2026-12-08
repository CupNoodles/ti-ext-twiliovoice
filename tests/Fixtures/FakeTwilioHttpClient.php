<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\Tests\Fixtures;

use Twilio\AuthStrategy\AuthStrategy;
use Twilio\Http\Client;
use Twilio\Http\Response;

/** Records Twilio API requests and answers them without the network */
class FakeTwilioHttpClient implements Client
{
    public array $requests = [];

    public function __construct(public int $statusCode = 201, public array $body = []) {}

    public function request(string $method, string $url,
        array $params = [], array $data = [], array $headers = [],
        ?string $user = null, ?string $password = null,
        ?int $timeout = null, ?AuthStrategy $authStrategy = null): Response
    {
        $this->requests[] = compact('method', 'url', 'data', 'user', 'password');

        $body = $this->body ?: ['sid' => 'CA00000000000000000000000000000001', 'status' => 'queued', 'to' => $data['To'] ?? null, 'from' => $data['From'] ?? null];

        return new Response($this->statusCode, json_encode($body));
    }
}
