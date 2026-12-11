<?php

namespace App\Enums;

/**
 * What an everyday activity helps a parent and child practise together.
 */
enum ActivityArea: string
{
    case Communication = 'communication';
    case JointAttention = 'joint_attention';
    case Play = 'play';
    case Reading = 'reading';
    case TurnTaking = 'turn_taking';
    case Routines = 'routines';
    case Social = 'social';
    case Sensory = 'sensory';
    case Bonding = 'bonding';

    /**
     * Get the human readable label for the area.
     */
    public function label(): string
    {
        return match ($this) {
            self::Communication => __('Communication'),
            self::JointAttention => __('Sharing attention'),
            self::Play => __('Interactive play'),
            self::Reading => __('Reading together'),
            self::TurnTaking => __('Turn-taking'),
            self::Routines => __('Everyday routines'),
            self::Social => __('Social interaction'),
            self::Sensory => __('Sensory-friendly play'),
            self::Bonding => __('Parent-child bonding'),
        };
    }

    /**
     * Get the icon shown with the area.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Communication => 'chat-bubble-left-right',
            self::JointAttention => 'eye',
            self::Play => 'puzzle-piece',
            self::Reading => 'book-open',
            self::TurnTaking => 'arrow-path',
            self::Routines => 'clock',
            self::Social => 'users',
            self::Sensory => 'hand-raised',
            self::Bonding => 'heart',
        };
    }
}
