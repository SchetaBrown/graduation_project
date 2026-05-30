<?php

namespace App\Enums;

enum Type
{
    public const PARTICIPANT_APPLICATION = 'participant_application';
    public const PARTICIPANT_CONSENT = 'participant_consent';
    public const MANAGER_APPLICATION = 'manager_application';
    public const MANAGER_CONSENT = 'manager_consent';
    public const MANAGER_PARTICIPANT_ORDER = 'manager_participant_order';
    public const OTHER = 'other';

    public static function values(): array
    {
        return [
            self::PARTICIPANT_APPLICATION,
            self::PARTICIPANT_CONSENT,
            self::MANAGER_APPLICATION,
            self::MANAGER_CONSENT,
            self::MANAGER_PARTICIPANT_ORDER,
            self::OTHER,
        ];
    }
}
