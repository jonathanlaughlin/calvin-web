(function ($, Drupal) {

  const slickSlider = (slickWrapper) => {

    const settings = {
      slidesToShow: 4,
      arrows: true,
      dots: false,
      infinite: false,
      fade: false,
      speed: 1000,
      pauseOnHover: false,
      autoplay: false,
      responsive: [
        {
          breakpoint: 1191,
          settings: {
            arrows: false,
            dots: true,
            slidesToShow: 3,
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            dots: true,
            centerMode: true,
            slidesToShow: 1,
          }
        }
      ]
    };

    // Init.
    slickWrapper.slick(settings);
  };

  if ($('.view-display-id-faculty_majors_programs > .row').length > 0) {
    $('.view-display-id-faculty_majors_programs > .row').each(function () {
      const slickWrapper = $(this);
      slickSlider(slickWrapper);
    });
  }
})(jQuery, Drupal);
