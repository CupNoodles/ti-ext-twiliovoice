<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\AutomationRules\Actions;

use CupNoodles\TwilioVoice\Classes\TwilioCaller;
use Igniter\Automation\Classes\BaseAction;
use Override;

/**
 * Automation action: phone a number and read out a message, eg. to alert the kitchen to a new order.
 */
class SendTwilioVoice extends BaseAction
{
    #[Override]
    public function actionDetails(): array
    {
        return [
            'name' => 'Send Twilio Voice call',
            'description' => 'Phone a number and read out a message, through Twilio',
        ];
    }

    #[Override]
    public function defineFormFields(): array
    {
        return [
            'fields' => [
                'to_phone' => [
                    'label' => 'lang:cupnoodles.twiliovoice::default.to_phone',
                    'type' => 'text',
                    'placeholder' => '+12125551234',
                    'comment' => 'lang:cupnoodles.twiliovoice::default.to_phone_comment',
                    'commentHtml' => true,
                ],
                'voice_message' => [
                    'label' => 'lang:cupnoodles.twiliovoice::default.voice_message',
                    'type' => 'text',
                    'comment' => 'lang:cupnoodles.twiliovoice::default.voice_message_comment',
                ],
            ],
        ];
    }

    #[Override]
    public function defineValidationRules(): array
    {
        return [
            'to_phone' => ['required', 'regex:'.TwilioCaller::PHONE_PATTERN],
            'voice_message' => ['required', 'string', 'max:1000'],
        ];
    }

    #[Override]
    public function triggerAction($params): void
    {
        resolve(TwilioCaller::class)->call((string)$this->model->to_phone, (string)$this->model->voice_message);
    }
}
