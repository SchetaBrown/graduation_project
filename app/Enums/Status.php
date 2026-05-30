<?php

namespace App\Enums;

enum Status
{
    public const PENDING_EDUCATION_MANAGER = 'pending_education_manager';
    public const PENDING_OLYMPIAD_MANAGER = 'pending_olympiad_manager';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';
    public const IN_CONTEST = 'in_contest';
    public const OUT_OF_CONTEST = 'out_of_contest';
    public const UPLOAD = 'uploaded';
    public const REGISTER_OPEN = 'register_open';
    public const REGISTER_CLOSED = 'register_closed';
    public const COMPLETED = 'completed';
    public const WILL_BE_AVAILABLE = 'will_be_available';
    public const DRAFT = 'draft';
    public const CONFIRMED = 'confirmed';
    public const ARRIVED = 'arrived';
    public const DEPARTED = 'departed';
    public const CANCELLED = 'cancelled';

    public static function values(): array
    {
        return [
            self::PENDING_EDUCATION_MANAGER,
            self::PENDING_OLYMPIAD_MANAGER,
            self::APPROVED,
            self::REJECTED,
            self::IN_CONTEST,
            self::OUT_OF_CONTEST,
            self::UPLOAD,
            self::REGISTER_OPEN,
            self::REGISTER_CLOSED,
            self::COMPLETED,
            self::WILL_BE_AVAILABLE,
        ];
    }
}
