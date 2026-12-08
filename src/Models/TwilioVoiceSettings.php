<?php

declare(strict_types=1);

namespace CupNoodles\TwilioVoice\Models;

use Igniter\Flame\Database\Model;
use Igniter\System\Actions\SettingsModel;

/**
 * @method static mixed get(string $key, mixed $default = null)
 * @method static bool set(string|array $key, mixed $value = null)
 * @mixin SettingsModel
 */
class TwilioVoiceSettings extends Model
{
    public array $implement = [SettingsModel::class];

    /** The same code as the TastyIgniter v3 version, so settings carry over */
    public string $settingsCode = 'cupnoodles_twiliovoice_settings';

    public string $settingsFieldsConfig = 'twiliovoicesettings';
}
