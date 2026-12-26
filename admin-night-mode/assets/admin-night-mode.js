(function ($) {
  'use strict';

  function updateButton(enabled) {
    var $item = $('#wp-admin-bar-anm-toggle > .ab-item');
    if (!$item.length) return;
    $item.text(enabled ? ANMSettings.strings.light : ANMSettings.strings.dark);
    $item.attr('title', enabled ? 'تغییر به حالت روشن' : 'تغییر به حالت شب');
  }

  $(function () {
    $('#wp-admin-bar-anm-toggle > .ab-item').on('click', function (event) {
      event.preventDefault();
      var next = !$('body').hasClass('anm-dark-mode');
      $('body').toggleClass('anm-dark-mode', next);
      updateButton(next);

      $.post(ANMSettings.ajaxUrl, {
        action: 'anm_toggle_mode',
        nonce: ANMSettings.nonce,
        enabled: next ? '1' : '0'
      }).fail(function () {
        $('body').toggleClass('anm-dark-mode', !next);
        updateButton(!next);
        window.alert(ANMSettings.strings.error);
      });
    });
  });
})(jQuery);
