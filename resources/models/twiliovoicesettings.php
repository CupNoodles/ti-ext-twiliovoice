<?php

return [
    'form' => [
        'toolbar' => [
            'buttons' => [
                'save' => [
                    'label' => 'lang:igniter::admin.button_save',
                    'class' => 'btn btn-primary',
                    'data-request' => 'onSave',
                    'data-progress-indicator' => 'igniter::admin.text_saving',
                ],
            ],
        ],
        'fields' => [
            'from_phone' => [
                'label' => 'lang:cupnoodles.twiliovoice::default.from_phone',
                'type' => 'text',
                'placeholder' => '+12125551234',
                'comment' => 'lang:cupnoodles.twiliovoice::default.from_phone_description',
                'commentHtml' => true,
            ],
            'twilio_sid' => [
                'label' => 'lang:cupnoodles.twiliovoice::default.twilio_sid',
                'type' => 'text',
                'span' => 'left',
                'comment' => 'lang:cupnoodles.twiliovoice::default.twilio_credentials_description',
            ],
            'twilio_auth_token' => [
                'label' => 'lang:cupnoodles.twiliovoice::default.twilio_auth_token',
                'type' => 'text',
                'span' => 'right',
                'attributes' => ['autocomplete' => 'off'],
            ],
        ],
    ],
];
