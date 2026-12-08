<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice;

use CupNoodles\TwilioVoice\AutomationRules\Actions\SendTwilioVoice;
use CupNoodles\TwilioVoice\Classes\TwilioCaller;
use CupNoodles\TwilioVoice\Http\Requests\TwilioVoiceSettingsRequest;
use CupNoodles\TwilioVoice\Models\TwilioVoiceSettings;
use Igniter\System\Classes\BaseExtension;
use Override;

class Extension extends BaseExtension
{
    public const string PERMISSION_MANAGE = 'CupNoodles.TwilioVoice.Manage';

    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->bind(TwilioCaller::class);
    }

    public function registerAutomationRules(): array
    {
        return [
            'actions' => [
                SendTwilioVoice::class,
            ],
        ];
    }

    #[Override]
    public function registerSettings(): array
    {
        return [
            'settings' => [
                'label' => 'lang:cupnoodles.twiliovoice::default.text_settings',
                'description' => 'lang:cupnoodles.twiliovoice::default.text_settings_desc',
                'icon' => 'fa fa-phone',
                'model' => TwilioVoiceSettings::class,
                'request' => TwilioVoiceSettingsRequest::class,
                'permissions' => [self::PERMISSION_MANAGE],
            ],
        ];
    }

    #[Override]
    public function registerPermissions(): array
    {
        return [
            self::PERMISSION_MANAGE => [
                'description' => 'lang:cupnoodles.twiliovoice::default.permission_manage',
                'group' => 'igniter::admin.permissions.name',
            ],
        ];
    }
}
