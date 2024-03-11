(function ($, Drupal) {

  if ($('.views-news-slider > .view-content').length > 0) {
    $('.views-news-slider > .view-content').each(function() {
      const sliderSpeed = $(this).attr('data-slide-speed');
      let dots = false;
      let slidesToShow = 3;

      if (window.matchMedia("(max-width: 990px)").matches) { 
        dots = true;
        slidesToShow = 1;
      }
      $(this).slick({
        slidesToShow: slidesToShow,
        infinite: false,
        variableWidth: true,
        arrows: true,
        dots: dots,
        fade: false,
        speed: 1000,
        pauseOnHover: false,
        autoplay: false,
        autoplaySpeed: sliderSpeed,
        responsive: [
          {
            breakpoint: 991,
            settings: {
              arrows: false,
            }
          },
          {
            breakpoint: 767,
            settings: {
              arrows: false,
              centerMode: true
            }
          }
        ]
      });
    });
  }

  if ($('.views-admission-events-slider > .view-content').length > 0) {
    $('.views-admission-events-slider > .view-content').each(function() {
      const sliderSpeed = $(this).attr('data-slide-speed');
      let dots = false;
      let slidesToShow = 3;

      if (window.matchMedia("(max-width: 990px)").matches) { 
        dots = true;
        slidesToShow = 1;
      }
      $(this).slick({
        slidesToShow: slidesToShow,
        infinite: false,
        variableWidth: true,
        arrows: true,
        dots: dots,
        fade: false,
        speed: 1000,
        pauseOnHover: false,
        autoplay: false,
        autoplaySpeed: sliderSpeed,
        responsive: [
          {
            breakpoint: 991,
            settings: {
              arrows: false,
            }
          },
          {
            breakpoint: 767,
            settings: {
              arrows: false,
              centerMode: true
            }
          }
        ]
      });
    });
  }
})(jQuery, Drupal);
