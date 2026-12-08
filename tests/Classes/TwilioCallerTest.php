<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\Tests\Classes;

use CupNoodles\TwilioVoice\AutomationRules\Actions\SendTwilioVoice;
use CupNoodles\TwilioVoice\Classes\TwilioCaller;
use CupNoodles\TwilioVoice\Models\TwilioVoiceSettings;
use CupNoodles\TwilioVoice\Tests\Fixtures\FakeTwilioHttpClient;
use Igniter\Automation\AutomationException;
use Igniter\Automation\Models\RuleAction;
use Illuminate\Support\Facades\Validator;

// Not a real SID: the caller doesn't check the format, and push protection flags realistic ones
const ACCOUNT_SID = 'ACtest';

beforeEach(function(): void {
    TwilioVoiceSettings::set([
        'from_phone' => '+15005550006',
        'twilio_sid' => ACCOUNT_SID,
        'twilio_auth_token' => 'test-token',
    ]);

    $this->http = new FakeTwilioHttpClient;
    app()->instance(TwilioCaller::class, new TwilioCaller($this->http));
});

it('places a call that reads the message', function(): void {
    $sid = resolve(TwilioCaller::class)->call('+12125551234', 'New order!');

    $request = $this->http->requests[0];
    expect($sid)->toBe('CA00000000000000000000000000000001')
        ->and($request['method'])->toBe('POST')
        ->and($request['url'])->toBe('https://api.twilio.com/2010-04-01/Accounts/'.ACCOUNT_SID.'/Calls.json')
        ->and($request['user'])->toBe(ACCOUNT_SID)
        ->and($request['password'])->toBe('test-token')
        ->and($request['data']['To'])->toBe('+12125551234')
        ->and($request['data']['From'])->toBe('+15005550006')
        ->and($request['data']['Twiml'])->toContain('<Say>New order!</Say>');
});

it('escapes the message, so it cannot break the call', function(): void {
    resolve(TwilioCaller::class)->call('+12125551234', 'Fish & chips <x>');

    expect($this->http->requests[0]['data']['Twiml'])->toContain('<Say>Fish &amp; chips &lt;x&gt;</Say>');
});

it('explains when Twilio is not set up', function(): void {
    TwilioVoiceSettings::set('twilio_auth_token', '');

    resolve(TwilioCaller::class)->call('+12125551234', 'New order!');
})->throws(AutomationException::class, 'Settings > Twilio Voice');

it('refuses numbers that are not E.164', function(): void {
    resolve(TwilioCaller::class)->call('212-555-1234', 'New order!');
})->throws(AutomationException::class, 'E.164');

it('reports Twilio errors as automation errors', function(): void {
    app()->instance(TwilioCaller::class, new TwilioCaller(new FakeTwilioHttpClient(400, [
        'code' => 21211, 'message' => "The 'To' number +12125551234 is not a valid phone number.", 'status' => 400,
    ])));

    resolve(TwilioCaller::class)->call('+12125551234', 'New order!');
})->throws(AutomationException::class, 'is not a valid phone number');

it('calls from the automation action with its fields', function(): void {
    $action = new SendTwilioVoice(new RuleAction(['to_phone' => '+12125551234', 'voice_message' => 'Order up']));

    $action->triggerAction([]);

    expect($this->http->requests)->toHaveCount(1)
        ->and($this->http->requests[0]['data']['Twiml'])->toContain('Order up');
});

it('validates the action fields', function(array $data, bool $passes): void {
    $rules = (new SendTwilioVoice)->defineValidationRules();

    expect(Validator::make($data, $rules)->passes())->toBe($passes);
})->with([
    'valid' => [['to_phone' => '+12125551234', 'voice_message' => 'Hi'], true],
    'no plus' => [['to_phone' => '12125551234', 'voice_message' => 'Hi'], false],
    'dashes' => [['to_phone' => '+1-212-555-1234', 'voice_message' => 'Hi'], false],
    'no message' => [['to_phone' => '+12125551234', 'voice_message' => ''], false],
]);
