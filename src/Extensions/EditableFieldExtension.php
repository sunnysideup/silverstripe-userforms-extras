<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;

class EditableFieldExtension extends Extension
{
    protected function updateCMSFields(FieldList $fields): void
    {
        foreach (['Options', 'DisplayRules'] as $name) {
            $grid = $fields->dataFieldByName($name);
            if (! $grid instanceof GridField) {
                continue;
            }

            // picked up by userforms-extras-cms.js
            $grid->addExtraClass('userforms-extras-add-last');

            if ($name === 'DisplayRules') {
                $grid->setDescription(
                    'For country, dropdown, radio and checkbox questions you can type what the visitor sees '
                    . '(e.g. "Germany"). It is saved as the stored value (e.g. "de").'
                );
            }
        }
    }
}
