(function ($, Drupal) {
  Drupal.behaviors.storySlider = {
    attach: function(context, settings) {
      if ($('.story-slider').length > 0) {
        $('.story-slider').each(function() {
          const sliderSpeed = $(this).attr('data-slide-speed');
          let dots = true;
          let slidesToShow = 3;
          if (window.matchMedia("(max-width: 767px)").matches) { 
            $(this).slick({
              dots: true,
              arrows: false,
              slidesToShow: 1,
              infinite: false,
              variableWidth: true,
              centerMode: false,
              fade: false,
              speed: 1000,
              autoplaySpeed: sliderSpeed,
              responsive: [
                {
                  breakpoint: 500,
                  settings: {
                    arrows: true,
                    centerMode: true
                  }
                }
              ],
              accessibility: false
            });
            $(this).find('a').each(function() {
              $(this).attr('tabindex', -1);
            });
            $(this).find('button').each(function() {
              $(this).attr('tabindex', -1);
            }); 
          }
          
        });
      }
    }
  }
})(jQuery, Drupal);
