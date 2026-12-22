<?php

declare(strict_types=1);

namespace Sunnysideup\UserformsExtras\Extensions;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;
use SilverStripe\UserForms\Model\EditableFormField;
use SilverStripe\UserForms\Model\Submission\SubmittedFileField;
use Sunnysideup\UserformsExtras\Api\Visibility;

/**
 * Runs for every answer, just before it is saved.
 */
class SubmittedFieldExtension extends Extension
{
    /**
     * Turn off to keep answers to questions that ended up hidden.
     */
    private static bool $clear_hidden_answers = true;

    protected function onPopulationFromField(EditableFormField $field): void
    {
        $answer = $this->getOwner();

        // e.g. a Member List Field without a group returns false, which fails validation
        if ($answer->getField('Value') === false) {
            $answer->Value = '';
        }

        if (! $answer->config()->get('clear_hidden_answers')) {
            return;
        }

        $request = Controller::curr()->getRequest();
        if (! Visibility::isHidden($field, array_merge($request->postVars(), $_FILES))) {
            // core can get this wrong, e.g. for conditions on checkbox groups
            $answer->Displayed = true;

            return;
        }

        $answer->Displayed = false;
        $answer->Value = null;

        if ($answer instanceof SubmittedFileField && $answer->UploadedFileID) {
            $answer->getUploadedFileFromDraft()?->doArchive();
            $answer->UploadedFileID = 0;
        }
    }
}
