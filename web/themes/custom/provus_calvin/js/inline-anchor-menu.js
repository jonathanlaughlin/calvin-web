(function ($, Drupal) {
  if ($('.block-provus-inline-anchor-menu').length > 0) {
    let anchor_menu_items = [];
    $('div.node__content h2').each(function() {
      if ($(this).hasClass("inline-anchor-menu__title")) {
        // Exclude the current component.
        return true;
      }
      const text = $(this).text().trim();
       console.log(text,$(this).attr('class'));
      if (text !== '') {
        // Replace space with dash.
        const id = text.replace(/\s+/g, '-').toLowerCase();
        // Update the ID attribute of the component wrapper.
        $(this).closest('.provus-component').attr('id', id);

        // Add anchor items.
        anchor_menu_items.push({
          'title': text,
          'href': '#' + id,
        });
      }
    });
   
    $('.block-provus-inline-anchor-menu').each(function() {
      // Check if there are items in the anchor_menu_items array.
      if (anchor_menu_items.length > 0) {
        const ulElement = $('.inline-anchor-menu__list');

        // Iterate through anchor_menu_items and create <li> elements.
        $.each(anchor_menu_items, function(index, item) {
          // Create an <a> element and append it to the <li>.
          const aElement = $('<a>').attr('href', item.href).text(item.title);
          const liElement = $('<li>').addClass('item').append(aElement);

          // Append the <li> to the ulElement.
          ulElement.append(liElement);
        });
      }
    });
  }
})(jQuery, Drupal);
