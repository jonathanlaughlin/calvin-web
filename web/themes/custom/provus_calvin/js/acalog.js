(($) => {
  $(function() {
    $('body:not(.path-admin) .acalog').acalogWidgetize({
      gateway: 'https://catalog.calvin.edu'
    });
    // ACALOG observer.
    new MutationObserver((mutations, observer) => {
      $(mutations).each((key, mutation) => {
        // Change Program Link text to Courses.
        if ($(mutation.target).find('.acalog-program-link').length > 0) {
          $(mutation.target).find('.acalog-program-link').text('Courses');
        }
        // Check Program Description.
        if ($(mutation.target).find('.acalog-program-core-description').length > 0 && ($(mutation.target).find('.acalog-program-core-description').children().text() == '')) {
          // Hide Program Description if empty.
          $(mutation.target).find('.acalog-program-core-description').hide();
        }
      });
    }).observe($('.acalog')[0], {
      childList: true,
      subtree: true,
    });
  });
})(jQuery);
