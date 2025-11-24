/**
 * @file
 * Global utilities.
 *
 */
(function($, Drupal) {

  'use strict';

  const mobileMenu = () => {
    // Main menu mobile dropdown.
    $('.tbm--mobile .tbm-item--has-dropdown').each(function() {
      const headerText = $(this).find('> .tbm-link-container a').text();
      const headerContainer = document.createElement('div');
      const headerDiv = document.createElement('div');
      const buttonPrevious = document.createElement('button');
      const buttonToggle = document.createElement('button');
      // Submenu header.
      $(headerContainer).addClass('tbm-submenu-header-container');
      $(headerDiv).addClass('tbm-submenu-header');
      $(headerDiv).text(headerText);
      $(buttonPrevious).addClass('tbm-submenu-header-previous');
      $(buttonPrevious).appendTo($(headerContainer));
      $(headerDiv).appendTo($(headerContainer));
      $(this).find('> .tbm-submenu').prepend(headerContainer);
      // Submenu button toggle.
      $(buttonToggle).addClass('tbm-submenu-inner-toggle tbm-submenu-toggle');
      $(this).find('.tbm-group').each(function() {
        $(this).find('> .tbm-link-container').append(buttonToggle);
      });
    });

    // Main menu mobile submenu dropdown.
    $('.tbm--mobile .tbm-item.tbm-group').each(function() {
      const headerText = $(this).find('> .tbm-link-container a').text();
      const headerContainer = document.createElement('div');
      const headerDiv = document.createElement('div');
      const buttonPrevious = document.createElement('button');
      const buttonToggle = document.createElement('button');
      // Submenu header.
      $(headerContainer).addClass('tbm-submenu-header-container');
      $(headerDiv).addClass('tbm-submenu-header');
      $(headerDiv).text(headerText);
      $(buttonPrevious).addClass('tbm-submenu-header-previous');
      $(buttonPrevious).appendTo($(headerContainer));
      $(headerDiv).appendTo($(headerContainer));
      $(this).find('.tbm-subnav').prepend(headerContainer);
      // Submenu button toggle.
      $(buttonToggle).addClass('tbm-submenu-inner-toggle tbm-submenu-toggle');
      if ($(this).find('> .tbm-link-container > .tbm-submenu-inner-toggle').length < 1) {
        $(this).find('> .tbm-link-container').append(buttonToggle);
      }
    });

    // Submenu previous function.
    $('.tbm-submenu-header-previous').each(function() {
      $(this).click(function() {
        $(this).closest('.tbm-item').removeClass('open');
        $(this).closest('.tbm-group-container').removeClass('show');
      });
    });

    // Submenu button toggle function.
    $('.tbm-submenu-inner-toggle').each(function() {
      $(this).click(function() {
        $(this).parents('.tbm-group').find('> .tbm-group-container').toggleClass('show');
      });
    });

    // Main menu position
    if ($(window).width() <= 991) {
      $('.header__primary-menu').insertAfter($('.burger-menu-title'));
    }
    else {
      $('.header__primary-menu').insertAfter($('.region-header'));
    }
  };

  Drupal.behaviors.provus = {
    attach: function(context, settings) {

      $('.layout-builder__link').each(function(i, v) {
        $(v).contents().eq(0).wrap('<span class="layout-builder__link-wrapped"></span>');
      });
      // Begin: Displaying LB Region
      // When using the layout builder,
      //   remember the user's preference regarding showing region lines.
      let glbpreviewaction = localStorage.getItem('glbpreviewaction');
      if (glbpreviewaction == 1) {
        $('#glb-toolbar-preview-regions').prop('checked', true);
        $('body').addClass('glb-preview-regions--enable')
      }

      $('.layout-builder-active #glb-toolbar-preview-regions').on('change', function () {
        let is_checked = $(this).is(':checked') ? 1 : 0;
        localStorage.setItem('glbpreviewaction', is_checked);
      })
      // End: LB Region Display

        function getId(url) {
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|shorts\/|watch\?v=|&v=)([^#&?]*).*/;
            const match = url.match(regExp);

            return (match && match[2].length === 11)
                ? match[2]
                : null;
        }

        $('.video-btn').on('click', function(e) {
            e.preventDefault();

            const videos = $(this).closest('.vertical-video--inner-wrapper').find('.vertical-video--iframe');
            const videoId = getId(videos.attr('video-url'));
            if (!videoId) {
                return;
            }

            videos.addClass('loaded');
            const iframeMarkup = `<iframe class="video_item_iframe js-video-item-iframe js-video-item-youtube" width="440" height="780" src="//www.youtube.com/embed/${videoId}?rel=0&amp;controls=1&amp;showinfo=0&amp;autoplay=1&amp;playsinline=1&amp;enablejsapi=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
            videos.append(iframeMarkup);
        });

      // Custom code here
      $('#searchCollapse').on('shown.bs.collapse', function () {
        $('#searchCollapse .form-search').focus()
      });

      $('#searchCollapse').on('hidden.bs.collapse', function () {
        $('#searchCollapse .form-search').blur();
      });

      $("#search-bar-toggle").click(function() {
        $(".search-bar-popup").show();
        $('.search-form form input.form-control').focus();
      });

      $("#search-bar-close").click(function() {
        $(".search-bar-popup").hide();
      });
      
        // Toggle the search bar via keyboard shortcut CMD+K or CTRL+K. ~lrobinson
        document.addEventListener('keydown', function(event) {
          const popup = document.querySelector('.search-bar-popup');
          const searchbox = document.getElementById("search-box");
        // Cmd+K or Ctrl+K toggles popup
        if ((event.ctrlKey && event.key === "k") || (event.metaKey && event.key === "k")) {
          event.preventDefault(); // Prevent default browser behavior
          const isHidden = window.getComputedStyle(popup).display === 'none';
          // Toggle visibility
          popup.style.display = isHidden ? 'block' : 'none';
          // Focus search box when showing
          if (isHidden && searchbox) {
            searchbox.focus();
          }
        }
          // Escape key hides popup
          if (event.key === "Escape") {
            if (popup && window.getComputedStyle(popup).display !== 'none') {
              popup.style.display = 'none';
            }
          }
        });

// Large banner video play/pause with session storage.
// Merge of the original jQuery toggle and the JavaScript session storage script.
// The new file honors the original jQuery varibles and patterns set in Drupal.

$(document).ready(function () {
    const $video = $('.large-banner-video video');
    const $btn = $('.large-banner-video-button');
    const SESSION_KEY_PAUSED_PREF = 'videoUserPaused';

    // --- Helper: update button classes + aria to match video state ---
    function updateButtonClass() {
        const vid = $video.get(0);
        if (!vid) return;

        const isPaused = vid.paused;
        $btn.toggleClass('play', isPaused);
        $btn.toggleClass('pause', !isPaused);

        // Accessibility: label reflects next action
        $btn.attr('aria-label', isPaused ? 'Play video' : 'Pause video');
        $btn.attr('aria-pressed', String(!isPaused));
    }

    // --- Calvin.edu component library click handlers (take precedence) ---
    $(document).on('click', '.large-banner-video-button.pause', function (e) {
        e.preventDefault();
        const vid = $video.get(0);
        if (vid) {
            vid.pause();
            sessionStorage.setItem(SESSION_KEY_PAUSED_PREF, 'true'); // Save preference
        }
        $(this).removeClass('pause').addClass('play');
        updateButtonClass();
    });

    $(document).on('click', '.large-banner-video-button.play', function (e) {
        e.preventDefault();
        const vid = $video.get(0);
        if (vid) {
            const playPromise = vid.play();
            if (playPromise && typeof playPromise.then === 'function') {
                playPromise.catch(err => console.debug('Video play() failed:', err));
            }
            sessionStorage.removeItem(SESSION_KEY_PAUSED_PREF); // Clear preference
        }
        $(this).removeClass('play').addClass('pause');
        updateButtonClass();
    });

    // --- Apply stored preference after metadata loads ---
    const vid = $video.get(0);
    if (vid) {
        const userPreference = sessionStorage.getItem(SESSION_KEY_PAUSED_PREF);

        $video.on('loadedmetadata', function () {
            if (userPreference === 'true') {
                vid.pause();
            }
            updateButtonClass();
        });

        // Sync button state on video events
        $video.on('play pause ended', function (e) {
            if (e.type === 'ended') {
                sessionStorage.removeItem(SESSION_KEY_PAUSED_PREF);
            }
            updateButtonClass();
        });

        // Defensive initial sync
        updateButtonClass();
    }
});

      // Navbar toggle.
      $('.navbar-toggler').click(function () {
        $(this).parent().toggleClass('burger-menu--expanded');
        $('#navbar-top').toggleClass('burger-menu--expanded');
      });

      // Navbar Overlay click.
      $('header .overlay').click(function () {
        $('.navbar-toggler').click();
      });

      // Menu hovered class.
      $("nav.menu--main ul.navbar-nav li.nav-item.dropdown a").focus(function(){
        $(this).parent().addClass('hovered');
      });

      $("nav.menu--main ul.navbar-nav li a.nav-link:not('.dropdown-toggle-main')").focus(function(){
        $('nav.menu--main ul.navbar-nav li.hovered').removeClass('hovered');
      });

      // Info menu toggle.
      $('.header__info__select').click(function() {
        $(this).toggleClass('expanded');
        $(this).siblings('.header__info__content').toggleClass('expanded');
      });

      // Block in megamenu.
      $('.tbm-block').each(function() {
        $(this).parents('.tbm-row').addClass('has-block');
      });

      // Menu remove overlay on document click.
      $(document).click(function(event) {
        if ($('.tbm-item--has-dropdown.open').length >= 1 &&
          $(event.target).parents('.navbar-collapse').length < 1) {
          $('.tbm-item--has-dropdown.open').removeClass('open');
        }
      });

      // Megamenu observer.
      new MutationObserver((mutations, observer) => {
        $(mutations).each((key, mutation) => {
          // Submenu offset.
          if (mutation.target.className !== null && mutation.target.className.includes('tbm-item--has-dropdown')) {
            const megamenuWidth = $('.open .tbm-submenu').outerWidth();
            const windowWidth = $(window).width();
            const offsetLeft = $('.open .tbm-submenu').offset()?.left;
            const totalOffset = megamenuWidth + offsetLeft;
            // Adjust offset if off view.
            if (totalOffset > windowWidth) {
              const newOffset = -Math.abs(totalOffset - windowWidth);
              $('.open .tbm-submenu').css('left', newOffset);
            }
          }
        });
      }).observe($('.tbm')[0], {
        attributes: true,
        attributeFilter: ['class'],
        attributeOldValue: true,
        childList: true,
        subtree: true,
      });

      // Mobile menu.
      setTimeout(function() {
        mobileMenu();
      }, 1000 );

      // Video.
      $('.video-component').each(function() {
        $(this).find('.btn').click(function() {
          $(this).closest('.video-component').toggleClass('show');
        });
      });

      // App check list.
      $('.block-application-checklist').each(function () {
        $(this).find('#application-check-list').change(function () {
          const rows = $(this).parent().next().find('.row');
          const row_id = $(this).val();
          rows.each(function() {
            $(this).hide();
          });

          // Show active item.
          $(this).parent().next().find('.application-check-list-' + row_id).show();
        });
      });

      // Sidebar Menu.
      $('.menu--basic-page-menu, .block-sidebar-custom-menu, .block-menu').each(function () {
        $(this).find("li.with-submenu, li.menu-item--expanded").each(function(){
          $(this).prepend("<a class='arrow' href='#'></a>");
        });
        $(this).find('li.with-submenu.menu-item--active-trail > a.arrow').addClass('expanded');
        $(this).find("li.with-submenu a.arrow, li.menu-item--expanded a.arrow").click(function(e) {
          e.preventDefault();
          if ($(this).hasClass('expanded')) {
            $(this).removeClass('expanded');
          } else {
            $(this).addClass('expanded');
          }
          $(this).siblings('ul.menu').slideToggle("fast");

        });

        $(this).find("h2").click(function (e) {
          if (window.matchMedia("(max-width: 767px)").matches) {
            $(this).toggleClass('expanded');
            $(this).parent().find('ul.nav').toggleClass('expanded');
            if ($(this).parent().find('ul.nav').hasClass('expanded')) {
              $(this).parent().find('ul.nav').slideDown();
            } else {
              $(this).parent().find('ul.nav').slideUp();
            }
          }
        });
      });

      // Event full view.
      $('.event__date-time__item-orig').each(function () {
        $(this).html($(this).html().replace(" - ", " &#8211; "));
        var time = $(this).find("time");

        // Target the second <time> element inside .smart-date--date
        var secondTimeElement = $(this).find('.smart-date--date time').eq(1);

        if (secondTimeElement) {
          // Get the current content of the <time> element
          var dateText = secondTimeElement.text();
          // Modify the text to add a comma before the year
          var modifiedDateText = dateText.replace(/(\d{2})(\s)(\d{4})$/, '$1, $3');

          // Set the modified text back to the <time> element
          secondTimeElement.text(modifiedDateText);
        }
      });

      // Program Accordion.
      $('.field--name-field-program-details-accordion .field--name-field-provus-title').each(function () {
        $(this).click(function() {
          $(this).toggleClass('expanded');

          if ($(this).hasClass('expanded')) {
            $(this).siblings('.field--name-field-provus-body').slideDown('fast');
          } else {
            $(this).siblings('.field--name-field-provus-body').slideUp('fast');
          }
        });
      });

      // Majors and Programs Search.
      $('#views-exposed-form-majors-and-programs-majors-and-programs .js-form-item-title').wrap("<div class='majors-programs__search'></div>");
      const resetButton = document.createElement('button');
      $(resetButton).addClass('btn btn-primary');
      $(resetButton).attr('id', 'majors-programs__reset');
      resetButton.innerHTML = Drupal.t('Reset');
      $('.majors-programs__search').append(resetButton);
      $('#majors-programs__reset').click(function () {
        window.location.href = window.location.origin + window.location.pathname;
        return false;
      })

      $(resetButton).attr('id', 'academic-calendar__reset');
      $('#views-exposed-form-provus-events-academic-calendar .js-form-item-title').wrap("<div class='academic-calendar__search'></div>");
      $('.academic-calendar__search').append(resetButton);

      $('#academic-calendar__reset').click(function () {
        window.location.href = window.location.origin + window.location.pathname;
        return false;
      })

      // Exposed Form Search submit.
      const searchIcon = document.createElement('div');
      $(searchIcon).addClass('search-icon');
      $('.views-exposed-form .js-form-item-title').prepend(searchIcon);
      $('.views-exposed-form .js-form-item-title .search-icon').click(function (e) {
        $(this).parents('form').submit();
      });

      // Exposed Form Search submit via keyboard.
      $('.views-exposed-form .js-form-item-title').keyup(function (e) {
        if (e.keyCode == 13) {
          $(this).parents('form').submit();
        }
       });

      // Search popup.
      $('.search-bar-popup .search-bar-popup__icon').click(function (e) {
        $(this).parents('form').submit();
      });

      // Search page reset.
      $('.search-reset').click(function () {
        $(this).parents('form').find('#edit-keys').val('');
        $(this).parents('form').submit();
      });

      // Search focus.
      setTimeout(function () {
        $('.path-search input[type="search"]').focus();
      }, 500);

      // Calendar active button.
      $('.calvin_calendar_buttons a').each(function () {
        if (location.pathname.indexOf($(this).attr('href')) >= 0) {
          $(this).addClass('active');
        }
      });

      // Publications.
      if ($('.news-type--publication').length > 0) {
        $('.request-more-info-form').hide();
      }
      if ($(window).width() >= 768) {
        $('.news-type--publication .news-featured-image').insertBefore('.news-body .node-sidebar > div:first-child');
      }
      else {
        $('.news-type--publication .news-featured-image').insertAfter('.news-type--publication > div:first-child');
      }

      $(window).resize(function(){
        if ($(this).width() > 991) {
          $('.header__primary-menu').insertAfter($('.region-header'));

          // Disable burger on small desktop.
          if ($('.navbar-collapse.show').length > 0) {
            $('.burger-menu--expanded').each(function(index) {
              $(this).removeClass('burger-menu--expanded');
            });
          }

          $('.tbm--mobile').closest('.tbm-item').removeClass('open');
          $('.tbm--mobile').closest('.tbm-group-container').removeClass('show');
        }

        if ($(this).width() <= 991) {
          $('.header__primary-menu').insertAfter($('.burger-menu-title'));

          if ($('.navbar-collapse.show').length > 0) {
            $('#navbar-main > .container').addClass('burger-menu--expanded');
            $('#navbar-top').addClass('burger-menu--expanded');
          }
        }

        // Publications.
        if ($(this).width() >= 768) {
          $('.news-type--publication .news-featured-image').insertBefore('.news-body .node-sidebar > div:first-child');
        }
        else {
          $('.news-type--publication .news-featured-image').insertAfter('.news-type--publication > div:first-child');
        }
      });

      // Accessibility fixes.
      $('.pagination.js-pager__items').each(function() {
        $(this).find('li').removeAttr('role');
      });

      const observer = new MutationObserver(function(mutationsList) {
        for (const mutation of mutationsList) {
          if (mutation.type === 'childList') {
            mutation.addedNodes.forEach(function(node) {
                if ($(node).hasClass('fc-daygrid-more-link')) {
                  $(node).removeAttr('aria-controls');
                  $(node).removeAttr('aria-expanded');
                }
                if ($(node).hasClass('slick-slide')) {
                  $(node).find('button.visually-hidden').attr('tabindex', -1);
                }
            });
          }
        }
      });

      // Configuration of the observer:
      const config = { childList: true, subtree: true };
      observer.observe(document.body, config);
    }
  }

})(jQuery, Drupal);


