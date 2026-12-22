<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FormField;

class CountryFieldExtension extends Extension
{
    /**
     * Country code, e.g. "nz". Used when the field has no default and no empty option.
     */
    private static string $default_country = '';

    protected function afterUpdateFormField(FormField $field): void
    {
        $owner = $this->getOwner();
        $default = strtolower((string) $owner->config()->get('default_country'));

        if ($default !== '' && ! $owner->Default && ! $owner->UseEmptyString) {
            $field->setValue($default);
        }
    }
}
