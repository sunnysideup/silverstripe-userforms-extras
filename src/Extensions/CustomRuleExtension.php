<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\i18n\i18n;
use SilverStripe\UserForms\Model\EditableFormField\EditableCountryDropdownField;
use SilverStripe\UserForms\Model\EditableFormField\EditableMultipleOptionField;

/**
 * Lets editors type what they see ("Germany") in a display rule; the stored value ("de") is saved.
 */
class CustomRuleExtension extends Extension
{
    protected function onBeforeWrite(): void
    {
        $rule = $this->getOwner();
        $typed = trim((string) $rule->FieldValue);
        $field = $rule->ConditionField();

        $options = match (true) {
            $field instanceof EditableCountryDropdownField => i18n::getData()->getCountries(),
            $field instanceof EditableMultipleOptionField => $field->Options()->map('Value', 'Title')->toArray(),
            default => [],
        };

        if ($typed === '' || isset($options[$typed])) {
            return;
        }

        $needle = mb_strtolower($typed);
        // values first ("DE"), then labels ("Germany")
        foreach (array_keys($options) as $value) {
            if (mb_strtolower((string) $value) === $needle) {
                $rule->FieldValue = (string) $value;

                return;
            }
        }

        foreach ($options as $value => $label) {
            if (mb_strtolower((string) $label) === $needle) {
                $rule->FieldValue = (string) $value;

                return;
            }
        }
    }
}
