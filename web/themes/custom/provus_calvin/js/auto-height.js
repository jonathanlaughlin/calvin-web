/**
 * @file
 * Set uniform height for cards.
 *
 */
(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.autoHeight = {
    attach: function (context, settings) {
      window.addEventListener('load', function () {
        if ($('.provus-card').length > 0) {
          $('.provus-card').matchHeight();
        }
      });
    }
  }
})(jQuery, Drupal);
