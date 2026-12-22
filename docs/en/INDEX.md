# Developer notes

See the [README](../../README.md) for what the module does.

| File | Job |
|---|---|
| `client/javascript/userforms-extras.js` | Front end: unnamed checkboxes, scrolling, rules on load |
| `client/javascript/userforms-extras-cms.js` | CMS: new grid rows at the bottom |
| `src/Api/Visibility.php` | Server-side copy of the browser's display rules |
| `src/Extensions/SubmittedFieldExtension.php` | Clears hidden answers before saving |
| `src/Extensions/CustomRuleExtension.php` | Turns a typed label into the stored value |

`Visibility` is used instead of `EditableFormField::isDisplayed()`, which differs from the browser for checkboxes and checkbox groups and ignores hidden pages and groups. Fields without display rules are never cleared.
