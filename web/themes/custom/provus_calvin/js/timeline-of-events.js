(function ($, Drupal) {
  Drupal.behaviors.timelineEvents = {
    attach: function (context, settings) {
      // Check for Timeline of Events in Tabs.
      if ($('.block-provus-tabs .timeline-of-events', context).length > 0) {
        $('.block-provus-tabs .timeline-of-events', context).each(function () {
          const tabSection = $(this).parents('div[class$="-tabs"]');
          const tabNav = tabSection.find('.nav-tabs');
          // Sticky scroll function.
          $(window).scroll(function() {
            const top = $(window).scrollTop();
            const sectionHeight = tabSection.height();
            const tabNavHeight = tabNav.height();
            const sectionOffset = tabSection.offset().top + sectionHeight - tabNavHeight;
            // Apply sticky class when section is in view.
            if (top >= tabSection.offset().top && top <= sectionOffset && $(window).width() > 767) {
              tabSection.css({ paddingTop: tabNav.outerHeight(true) });
              tabSection.addClass('sticky');
            }
            else {
              tabSection.css({ paddingTop: 0 });
              tabSection.removeClass('sticky');
            }
          });
          // Scroll to section function.
          tabNav.find('.nav-item .btn').each(function () {
            $(this).click(function() {
              $('html, body').animate({
                scrollTop: tabSection.offset().top
              }, 10);
            });
          });
        });
        // Check for tab item reference in URL.
        const hash = window.location.hash;
        if (hash.indexOf('#tab-') >= 0 && $(hash).length > 0) {
          const tabSection = $(hash).parents('div[class$="-tabs"]');
          const tabPanes = tabSection.find('.tab-pane');
          const tabNavs = tabSection.find('.nav-tabs .nav-item .btn');
          // Set URL referenced tab as active.
          tabPanes.each(function () {
            $(this).removeClass('active show');
          });
          $(hash).addClass('active show');
          tabNavs.each(function () {
            $(this).removeClass('active');
          });
          $(hash + '-tab').addClass('active');
        }
      }
    }
  };
})(jQuery, Drupal);
