(function ($, Drupal) {
  Drupal.behaviors.prometProvusToc = {
    attach: function (context, settings) {
      // Find all headings within the table of contents block.
      $('.node-body').find('h2, h3, h4, h5').each(function () {
        // Get the text of the heading and slugify it.
        const text = $(this).text().trim().replace("&nbsp;", "");
        const id = text.toLowerCase().replace(/\s+/g, '-');

        // Add the slugified text as the ID of the heading.
        $(this).attr('id', id);
        $(this).text(text);
      });

      $('#toc-component', context).each(function () {
        // Find the body contents and the source content
        var sourceContent = $(this).parents('.node-body').find('.field--name-body').slice(-1);
        // Check if source content exists and contains more than one heading
        if (sourceContent && sourceContent.find('h2, h3, h4, h5').length > 1) {
          $(this).parents('.tbm-row').addClass('has-block'); // Add a class to indicate that there's content
          var toc = $('<ul class="toc list-unstyled"></ul>'); // Create the Table of Contents
          var parentListItems = [toc]; // Array to store parent list items

          sourceContent.find('h2, h3, h4, h5').each(function (index, heading) {
            var listItem = $('<li></li>'); // Create a list item for each heading
            var cleanHeading = $(heading).text(); // Clean the heading text
            var link = $('<a></a>').text(cleanHeading).attr('href', '#' + $(heading).attr('id')); // Create a link for the heading
            listItem.append(link); // Append the link to the list item
            var headLevel = parseInt(heading.tagName.substring(1)); // Get the heading level
            var level = headLevel - 2; // Calculate the nesting level
            var parentListItem = parentListItems[level] || toc; // Get the parent list item
            parentListItem.append(listItem); // Append the list item to the parent
            parentListItems[level + 1] = $('<ul></ul>'); // Create a nested list for the next level
            listItem.append(parentListItems[level + 1]); // Append the nested list to the current list item
          });

          $(this).html(toc); // Append the Table of Contents to the designated div
        } else {
          $(this).closest('.calvin-toc-blocks').remove(); // Remove the block if empty
        }
      });
    }
  };
})(jQuery, Drupal);
