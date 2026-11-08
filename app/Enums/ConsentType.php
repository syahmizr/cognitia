<?php

namespace App\Enums;

enum ConsentType: string
{
    case ParentDataProcessing = 'parent_data_processing';
    case ObserverPrivacyAcknowledgement = 'observer_privacy_acknowledgement';

    /**
     * Get the current version of the consent document the user agrees to.
     */
    public function documentVersion(): string
    {
        return '1.0';
    }
}
