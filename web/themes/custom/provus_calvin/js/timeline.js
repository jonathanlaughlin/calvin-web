(function ($, Drupal) {
  if ($('.block-provus-timeline').length > 0) {
    $('.block-provus-timeline').each(function() {
      const container =  $(this).find('.timeline__contents__wrapper');
      const itemsWrapper =  $(this).find('.nav-timeline');
      const btnShowMore = $(this).find('#timeline-show-more');
      const showMoreLabel = btnShowMore.text();
      const componentWrapper = $(this).find('.timeline');

      if (getTimelineItemsTotalHeight() > 470) {
        $(this).find('.show-more').show();
      } else {
        $(this).find('.show-more').hide();
      }

      $(btnShowMore).click((e)=>{
        e.preventDefault();
        const parentContainer = container.parent('.timeline__contents');
        if (parentContainer.hasClass('is-expanded')) {
          parentContainer.removeClass('is-expanded');
          $(btnShowMore).text(showMoreLabel);
          updateMarginBottom(60)
        } else {
          parentContainer.addClass('is-expanded');
          $(btnShowMore).text('- Show less');
          updateMarginBottom(getTimelineItemsTotalHeight()-410)
        }
      });

      function updateMarginBottom(value) {
        if (screen.width > 991) {
          componentWrapper.css("margin-bottom",  value + 'px');
        }
      }

      function getTimelineItemsTotalHeight() {
        const timelineItems = Array.from(itemsWrapper.find('li'));
        return timelineItems.reduce((sum, li) => sum + li.offsetHeight, 0);
      }
    });
  }
})(jQuery, Drupal);
