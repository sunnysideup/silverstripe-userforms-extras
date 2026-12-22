<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Api;

use SilverStripe\UserForms\Model\EditableCustomRule;
use SilverStripe\UserForms\Model\EditableFormField;
use SilverStripe\UserForms\Model\EditableFormField\EditableCheckbox;
use SilverStripe\UserForms\Model\EditableFormField\EditableFieldGroup;
use SilverStripe\UserForms\Model\EditableFormField\EditableFieldGroupEnd;
use SilverStripe\UserForms\Model\EditableFormField\EditableFormStep;

/**
 * Works out what the visitor could see, the same way the browser does it.
 *
 * EditableFormField::isDisplayed() is not used: it differs from the browser for
 * checkboxes and checkbox groups, and ignores hidden pages and field groups.
 * Fields without display rules are never treated as hidden.
 */
class Visibility
{
    /**
     * Is the field, or the page or group it is in, hidden by its display rules?
     */
    public static function isHidden(EditableFormField $field, array $data): bool
    {
        $page = null;
        $groups = [];
        foreach ($field->Parent()->Fields() as $other) {
            if ($other instanceof EditableFormStep) {
                $page = $other;
                $groups = [];
            } elseif ($other instanceof EditableFieldGroup) {
                $groups[] = $other;
            } elseif ($other instanceof EditableFieldGroupEnd) {
                array_pop($groups);
            }

            if ($other->ID === $field->ID) {
                break;
            }
        }

        foreach (array_filter([$page, ...$groups, $field]) as $item) {
            if (self::isHiddenByOwnRules($item, $data)) {
                return true;
            }
        }

        return false;
    }

    protected static function isHiddenByOwnRules(EditableFormField $field, array $data): bool
    {
        $results = [];
        foreach ($field->DisplayRules() as $rule) {
            $controller = $rule->ConditionField();
            if ($controller && $controller->exists()) {
                $results[] = self::matches($rule, $controller, $data[$controller->Name] ?? null);
            }
        }

        if ($results === []) {
            return false;
        }

        $met = $field->DisplayRulesConjunctionNice() === '||'
            ? in_array(true, $results, true)
            : ! in_array(false, $results, true);

        // a met rule flips the initial state
        return (bool) $field->ShowOnLoad === $met;
    }

    /**
     * @param mixed $value the submitted value of the controlling field
     */
    public static function matches(EditableCustomRule $rule, EditableFormField $controller, $value): bool
    {
        $target = (string) $rule->FieldValue;
        $isBlank = $value === null || $value === '' || $value === [];
        $isGroup = $controller->isCheckBoxGroupField();
        $isSingleCheckbox = $controller instanceof EditableCheckbox;

        $equals = match (true) {
            $isSingleCheckbox => ! $isBlank,
            $isGroup => in_array($target, array_map('strval', (array) $value), true),
            default => ! is_array($value) && (string) $value === $target,
        };

        $compare = function () use ($value, $target): ?int {
            $value = $value === null || $value === '' ? 0 : $value;

            return is_numeric($value) && is_numeric($target) ? (float) $value <=> (float) $target : null;
        };

        return match ((string) $rule->ConditionOption) {
            'IsBlank' => $isBlank,
            'IsNotBlank' => ! $isBlank,
            'HasValue' => $equals,
            'ValueNot' => ! $equals,
            'ValueLessThan' => $compare() === -1,
            'ValueLessThanEqual' => in_array($compare(), [-1, 0], true),
            'ValueGreaterThan' => $compare() === 1,
            'ValueGreaterThanEqual' => in_array($compare(), [0, 1], true),
            default => false,
        };
    }
}
