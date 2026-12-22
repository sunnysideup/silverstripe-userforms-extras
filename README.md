# Userforms Extras

Fixes and small improvements for `silverstripe/userforms` (Silverstripe 6). It works for User Defined Form pages and for form content blocks. Install it and run `dev/build flush=1`; no code changes are needed.

## What it does

**For visitors**

- Spam widgets with an unnamed checkbox (e.g. Altcha) no longer crash form validation, which stopped "Next" and skipped checks on submit.
- "Next" and "Submit" scroll to the first error.
- After submitting, the page leaves room above the thank-you message, so fixed banners do not cover it.
- Display rules also apply to values that are already filled in when the page loads.

**Saved and emailed answers**

- Answers to questions hidden by display rules (also inside a hidden page or field group) are not saved, and hidden uploads are deleted and not emailed.
- A Member List Field without a group no longer stops the form being submitted.

**In the CMS**

- Display rules: you can type the label ("Germany") and the stored value ("de") is saved. Existing rules are converted when they are next saved.
- "Add" puts new options and display rules at the bottom.
- "Member List Field" is no longer offered when adding fields.

## Configuration

See `_config/userforms-extras.yml.example`.

## Good to know

- The Altcha expiry is raised from 20 seconds to 10 minutes. A solved challenge can be re-used until it expires.
- Altcha only works on `https://` (or `localhost`). On plain `http://` it stays on "Verifying...".
- Where the webpack requirements backend adds integrity hashes, run `dev/build` after changing the JavaScript, or the browser blocks the file.
