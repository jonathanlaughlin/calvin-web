(function ($, Drupal) {
  Drupal.behaviors.calvinAdminBehavior = {
    attach: function (context, settings) {

      // Remove broken about text format label.
      $('a[href*="/filter/tips"]', context).filter(function () {
        return $(this).text() == "About text formats";
      }).remove();
    }
  };
})(jQuery, Drupal);
