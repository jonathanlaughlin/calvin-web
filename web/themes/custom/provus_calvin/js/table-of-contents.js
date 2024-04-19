// photo gallery
(function ($, Drupal) {
  $('#toc-component').each(function () {
    var bodyContents = $(this).parents('.node-body').find('.block-field-blocknodepoliciesbody').slice(-1);
    const sourceContent = bodyContents.find('.field--name-body');
    if (sourceContent) {
      $(this).parents('.tbm-row').addClass('has-block');

      // Initialize empty Table of Contents
      var toc = $('<ul class="toc"></ul>');
      var parentListItems = [toc]; // Array to store parent list items

      var headings = sourceContent.find('h2, h3, h4, h5');
      // Apply only if more than 1 headings.
      if (headings.length > 1) {
        // Find all headings within the source content
        headings.each(function (index, heading) {
          // Create a list item for each heading
          var listItem = $('<li></li>');
          var cleanHeadig = $(heading).text()
          var link = $('<a></a>').text($(heading).text());
          link.attr('href', '#' + $(heading).attr('id')); // Set href to the heading's ID
          listItem.append(link);

          // Check heading level to determine nesting
          var level = parseInt(heading.tagName.substring(1)) - 2; // Adjust the level to start from 0
          var parentListItem = parentListItems[level]; // Get the parent list item for the current heading level

          // Append the current heading to the correct parent list item
          parentListItem.append(listItem);

          // Update the parent list items array
          parentListItems[level + 1] = $('<ul></ul>'); // Create a new nested list for the next level
          listItem.append(parentListItems[level + 1]); // Append the nested list to the current list item
        });
        // Append Table of Contents to the designated div
        $(this).append(toc);
      } else {
        // Remove the block if empty.
        $(this).closest('.calvin-toc-blocks').remove();
      }
    }    
  });
})(jQuery, Drupal);
