/* global jQuery */
(function ($) {
  $.entwine('ss', ($$) => {
    // GridFieldAddNewInlineButton puts new rows at the top; move them to the bottom
    $$('.ss-gridfield.ss-gridfield-editable.userforms-extras-add-last').entwine({
      onaddnewinline (e) {
        if (e.target !== this[0]) {
          return
        }
        this._super(e)
        const $body = this.find('tbody:first')
        $body.append($body.children('.ss-gridfield-inline-new:first'))
        $$('.ss-gridfield-orderable tbody').rebuildSort()
      }
    })
  })
})(jQuery)
