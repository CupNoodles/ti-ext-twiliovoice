<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\Http\Requests;

use CupNoodles\TwilioVoice\Classes\TwilioCaller;
use Igniter\System\Classes\FormRequest;

class TwilioVoiceSettingsRequest extends FormRequest
{
    public function attributes(): array
    {
        return [
            'from_phone' => lang('cupnoodles.twiliovoice::default.from_phone'),
            'twilio_sid' => lang('cupnoodles.twiliovoice::default.twilio_sid'),
            'twilio_auth_token' => lang('cupnoodles.twiliovoice::default.twilio_auth_token'),
        ];
    }

    public function rules(): array
    {
        return [
            'from_phone' => ['required', 'string', 'regex:'.TwilioCaller::PHONE_PATTERN],
            // Account SIDs are AC followed by 32 hexadecimal characters
            'twilio_sid' => ['required', 'string', 'regex:/^AC[0-9a-fA-F]{32}$/'],
            'twilio_auth_token' => ['required', 'string', 'max:128'],
        ];
    }

    public function messages(): array
    {
        return [
            'from_phone.regex' => lang('cupnoodles.twiliovoice::default.error_phone_format'),
            'twilio_sid.regex' => lang('cupnoodles.twiliovoice::default.error_sid_format'),
        ];
    }
}
