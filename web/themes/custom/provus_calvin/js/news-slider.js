(function ($, Drupal) {
  Drupal.behaviors.newsSlider = {
    attach: function(context, settings) {
      if ($('.views-news-slider > .view-content').length > 0) {
        $('.views-news-slider > .view-content').each(function() {
          // console.log($(this).find('button'));
          $(this).find('a').each(function() {
            $(this).attr('tabindex', -1);
          });
          const sliderSpeed = $(this).attr('data-slide-speed');
          $(this).slick({
            slidesToShow: 2,
            infinite: false,
            variableWidth: true,
            arrows: true,
            dots: false,
            fade: false,
            speed: 1000,
            pauseOnHover: false,
            autoplay: false,
            autoplaySpeed: sliderSpeed,
            centerMode: false,
            responsive: [
              {
                breakpoint: 1191,
                settings: {
                  arrows: false,
                  dots: true,
                  slidesToShow: 2,
                  centerMode: false
                }
              },
              {
                breakpoint: 767,
                settings: {
                  arrows: false,
                  dots: true,
                  slidesToShow: 1,
                  centerMode: true
                }
              }
            ],
            accessibility: false
          });

        });
      }
    
      if ($('.views-admission-events-slider > .view-content').length > 0) {
        $('.views-admission-events-slider > .view-content').each(function() {
          $(this).find('a').each(function() {
            $(this).attr('tabindex', -1);
          });
          const sliderSpeed = $(this).attr('data-slide-speed');
          $(this).slick({
            slidesToShow: 2,
            infinite: false,
            variableWidth: true,
            arrows: true,
            dots: false,
            fade: false,
            speed: 1000,
            pauseOnHover: false,
            autoplay: false,
            autoplaySpeed: sliderSpeed,
            centerMode: false,
            responsive: [
              {
                breakpoint: 991,
                settings: {
                  arrows: true,
                  dots: false,
                  slidesToShow: 2,
                  centerMode: false
                }
              },
              {
                breakpoint: 767,
                settings: {
                  arrows: false,
                  dots: true,
                  slidesToShow: 1,
                  centerMode: true
                }
              }
            ],
            accessibility: false
          });
        });
      }
    }
  }

})(jQuery, Drupal);
