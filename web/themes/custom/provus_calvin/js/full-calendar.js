/**
 * @file
 * Global utilities.
 *
 */
(function($) {
  // Wait for the calendar events to populate.
  $(window).on('load', function () {
    if ($('.fc-daygrid-day-events').length > 0) {
      // Loop through all the days.
      $('.fc-daygrid-day-events').each(function () {
        if ($(this).find('.fc-daygrid-event-harness').length > 0) {
          var eventsLength = $(this).find('.fc-daygrid-event-harness').length;
          // Loop through all the days with events.
          $(this).find('.fc-daygrid-event-harness').each(function (i, event) {
            // Hide excess.
            if (i >= 4) {
              $(this).addClass('hidden');
            }
          });
          // Append button.
          if (eventsLength > 4) {
            const expandButton = document.createElement('button');
            const remaining = eventsLength - 4;
            expandButton.innerHTML = `+ ${remaining} more`;
            $(expandButton).addClass('fc-daygrid-show-more');
            $(expandButton).appendTo($(this));
          }
        }
      });

      // Expand button function.
      $('.fc-daygrid-show-more').each(function () {
        $(this).click(function () {
          $(this).parent().find('.hidden').each(function () {
            $(this).removeClass('hidden');
          });
          $(this).remove();
        });
      });
    }
  });

})(jQuery);
