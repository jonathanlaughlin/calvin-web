(function ($, Drupal) {
  if ($('.slide-show-with-items-container').length > 0) {
    $('.slide-show-with-items-container').each(function() {
      const sliderSpeed = $(this).attr('data-slide-speed');
      const sliderAutoplay = $(this).attr('data-autoplay');
      $(this).slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        fade: false,
        speed: 1000,
        pauseOnHover: false,
        autoplay: sliderAutoplay == 'true' ? true : false,
        autoplaySpeed: sliderSpeed,
        responsive: [
          {
            breakpoint: 991,
            settings: {
              arrows: false,
              centerMode: true
            }
          }
        ]
      });
    });


    // Slideshow.
    window.addEventListener('load',function(){
      $(".slide-show-with-items-container").each(function(){
        let playPauseContainer = document.createElement('div');
        let playBtn = document.createElement('div');
        let pauseBtn = document.createElement('div');

        $(playPauseContainer).addClass('play-pause-container');
        $(playBtn).addClass('play-btn');
        $(playBtn).addClass('hide');
        $(pauseBtn).addClass('pause-btn');
        $(playBtn).appendTo($(playPauseContainer));
        $(pauseBtn).appendTo($(playPauseContainer));
        $(playPauseContainer).appendTo($(this).parent().find('.play-pause-controls'));


        $(pauseBtn).on('click', function(){
          $(this).addClass('hide');
          $(playBtn).removeClass('hide');
          $(this).parents('.slideshow-with-items-container').find('.slide-show-with-items-container').slick('slickPause');
        });
        $(playBtn).on('click', function(){
          $(this).addClass('hide');
          $(pauseBtn).removeClass('hide');
          $(this).parents('.slideshow-with-items-container').find('.slide-show-with-items-container').slick('slickPlay');
        });
      });
    });

    $(window).resize(function() {
      setTimeout(function() {
        $('.play-btn.hide').each(function() {
          $(this).parents('.slideshow-with-items-container').find('.slide-show-with-items-container').slick('slickPlay');
        })
        $('.pause-btn.hide').each(function() {
          $(this).parents('.slideshow-with-items-container').find('.slide-show-with-items-container').slick('slickPause');
        })
      }, 1000 );
    });
  }
})(jQuery, Drupal);
