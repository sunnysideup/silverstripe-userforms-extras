<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\View\Requirements;

/**
 * For UserDefinedFormController, which is also used by form blocks.
 */
class ControllerExtension extends Extension
{
    protected function onAfterInit(): void
    {
        $record = $this->getOwner()->data();
        if ($record && ! $record->config()->get('block_default_userforms_js')) {
            Requirements::javascript('sunnysideup/userforms-extras:client/javascript/userforms-extras.js');
        }
    }

    /**
     * Never email an upload from a field the visitor could not see.
     */
    protected function updateEmailData(array &$emailData, array &$attachments): void
    {
        foreach ($emailData['Fields'] as $field) {
            if (! $field->Displayed) {
                unset($attachments[$field->Name]);
            }
        }
    }
}
