<?php

return [
    'text_settings' => 'Twilio Voice',
    'text_settings_desc' => 'Twilio account and phone number for voice call automations.',
    'permission_manage' => 'Manage Twilio Voice settings',

    'from_phone' => 'Twilio phone number',
    'from_phone_description' => 'The number calls come from: a number in your Twilio account with Voice enabled, in <a href="https://www.twilio.com/docs/glossary/what-e164" target="_blank">E.164</a> format, eg. +12125551234.',
    'twilio_sid' => 'Account SID',
    'twilio_auth_token' => 'Auth token',
    'twilio_credentials_description' => 'From the Account Info panel on your Twilio console home page (not API keys).',

    'to_phone' => 'Phone number to call',
    'to_phone_comment' => 'In <a href="https://www.twilio.com/docs/glossary/what-e164" target="_blank">E.164</a> format, eg. +12125551234.',
    'voice_message' => 'Message',
    'voice_message_comment' => 'Read aloud when the call is answered. Keep it short: Twilio charges by the minute.',

    'error_phone_format' => 'Enter the number in E.164 format: a + and the country code, eg. +12125551234.',
    'error_sid_format' => 'The account SID starts with AC followed by 32 letters and numbers.',
    'error_not_configured' => 'Twilio Voice: set the Twilio phone number, account SID and auth token in Settings > Twilio Voice.',
    'error_to_phone' => 'Twilio Voice: "%s" is not a phone number in E.164 format, eg. +12125551234.',
    'error_call_failed' => 'Twilio Voice: the call to %s failed: %s',
];
