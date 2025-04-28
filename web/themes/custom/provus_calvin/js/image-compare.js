(function ($, Drupal) {
  Drupal.behaviors.imageCompare = {
    attach: function(context, settings) {
      function responsiveAdjustments() {
        $('.image-compare-slider').each(function() {
          const width = $(this).width();
          $(this).find('.slick-slide').each(function() {
            $(this).width(width);
          });
          $(this).find('.cocoen').each(function() {
            $(this).width(width);
          });
          $(this).find('.cocoen > div img').each(function() {
            $(this).width(width);
          });
          $(this).find('.cocoen > div').each(function() {
            $(this).css('width', '');
          });
          $(this).find('.cocoen-drag').each(function() {
            $(this).css('left', '');
          });
        });
      }

      const prevWidth = window.innerWidth;
      if ($('.image-compare-slider__slider').length > 0) {
        // Initialize slick.
        $('.image-compare-slider__slider').each(function() {
          if (!window.matchMedia("(max-width: 1023px)").matches) {
            $(this).slick({
              dots: true,
              arrows: true,
              slidesToShow: 1,
              infinite: true,
              variableWidth: true,
              centerMode: true,
              fade: false,
              autoplay: false,
              speed: 1000,
              draggable: false,
              adaptiveHeight: true,
              swipe: false,
              accessibility: false
            });
          }
        });
        // Add adjustments on initial load.
        responsiveAdjustments();
      }
      // Responsive.
      $(window).resize(function() {
        let currentWindowWidth = window.innerWidth;
        // Check if only the width is resizing.
        if (currentWindowWidth !== prevWidth) {
          setTimeout(function() {
            if (!window.matchMedia("(max-width: 1023px)").matches) {
              // Refresh slick on resize.
              $('.image-compare-slider__slider').slick('refresh');
              responsiveAdjustments();
            }
          }, 1000 );
        }
      });
    }
  }
})(jQuery, Drupal);
