/* global jQuery */
(function ($) {
  if (!$) {
    return
  }

  let counter = 0

  /**
   * jQuery Validate crashes on a checkbox or radio without a name (the Altcha
   * spam widget has one), which stops "Next" and skips all checks on submit.
   */
  function nameUnnamedInputs () {
    $('.userform').find('input:checkbox:not([name]), input:radio:not([name])').each(function () {
      counter += 1
      this.name = 'userforms_extras_ignore_' + counter
      if (this.closest('altcha-widget')) {
        this.setAttribute('data-msg-required', 'Please wait for the security check to finish.')
      }
    })
  }

  /**
   * Userforms only applies display rules when a value changes, so apply them
   * once for values that are already filled in (defaults, returned forms).
   */
  function applyRulesOnLoad () {
    $('.userform').find('select, textarea, input').each(function () {
      const $input = $(this)
      if ($input.is(':checkbox')) {
        // twice, so that it ends up as it was
        if (this.checked && !this.closest('altcha-widget')) {
          this.click()
          this.click()
        }
      } else if ($input.is(':radio')) {
        if (this.checked) {
          this.click()
        }
      } else if (!$input.is('[type=hidden], :file, :submit, :button') && $input.val()) {
        $input.trigger('change').trigger('keyup')
      }
    })
  }

  /**
   * Scroll to the first error, instead of the top of the form.
   */
  function scrollToError ($form) {
    const $error = $form.find('span.error:visible').first()
    if (!$error.length) {
      return
    }
    const $holder = $error.closest('.field')
    const top = ($holder.length ? $holder : $error).offset().top - 120
    $('html, body').stop(true).animate({ scrollTop: Math.max(top, 0) }, 'slow')
  }

  /**
   * After submitting, leave room above the "Thanks" message (#uff). The browser
   * puts it hard against the top, and late loading content can move it away.
   */
  $(window).on('load', function () {
    const thanks = document.getElementById('uff')
    if (thanks && window.location.hash === '#uff') {
      window.setTimeout(function () {
        $('html, body').stop(true).animate({ scrollTop: Math.max($(thanks).offset().top - 150, 0) }, 200)
      }, 100)
    }
  })

  $(function () {
    nameUnnamedInputs()
    // the spam widget renders later
    new window.MutationObserver(nameUnnamedInputs).observe(document.body, { childList: true, subtree: true })

    $(document).on('click', '.userform .step-button-next, .userform :submit', function () {
      const $form = $(this).closest('.userform')
      // after userforms has validated
      window.setTimeout(function () {
        scrollToError($form)
      }, 0)
    })

    window.setTimeout(applyRulesOnLoad, 0)
  })
})(window.jQuery)
