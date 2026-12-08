<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\Classes;

use CupNoodles\TwilioVoice\Models\TwilioVoiceSettings;
use Igniter\Automation\AutomationException;
use Twilio\Exceptions\TwilioException;
use Twilio\Http\Client as HttpClient;
use Twilio\Rest\Client;
use Twilio\TwiML\VoiceResponse;

/**
 * Places a Twilio call that reads a message aloud.
 */
class TwilioCaller
{
    /** Phone numbers in E.164 format, eg. +12125551234 */
    public const string PHONE_PATTERN = '/^\+[1-9]\d{6,14}$/';

    /** @param ?HttpClient $httpClient Replaces Twilio's HTTP client, for tests */
    public function __construct(protected ?HttpClient $httpClient = null) {}

    /**
     * @return string The Twilio call SID
     *
     * @throws AutomationException
     */
    public function call(string $to, string $message): string
    {
        $from = trim((string)TwilioVoiceSettings::get('from_phone'));
        $accountSid = trim((string)TwilioVoiceSettings::get('twilio_sid'));
        $authToken = trim((string)TwilioVoiceSettings::get('twilio_auth_token'));

        if ($from === '' || $accountSid === '' || $authToken === '') {
            throw new AutomationException(lang('cupnoodles.twiliovoice::default.error_not_configured'));
        }

        $to = trim($to);
        if (!preg_match(self::PHONE_PATTERN, $to)) {
            throw new AutomationException(sprintf(lang('cupnoodles.twiliovoice::default.error_to_phone'), $to));
        }

        // VoiceResponse escapes the message, so characters like & and < can't break the call's XML
        $twiml = new VoiceResponse;
        $twiml->say($message);

        try {
            $client = new Client($accountSid, $authToken, null, null, $this->httpClient);
            $call = $client->calls->create($to, $from, ['twiml' => (string)$twiml]);
        } catch (TwilioException $e) {
            throw new AutomationException(sprintf(lang('cupnoodles.twiliovoice::default.error_call_failed'), $to, $e->getMessage()), 0, $e);
        }

        return (string)$call->sid;
    }
}
