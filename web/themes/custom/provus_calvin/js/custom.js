/**
 * @file
 * Global utilities.
 *
 */
(function($, Drupal) {

  'use strict';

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

      // Custom code here
      $('#searchCollapse').on('shown.bs.collapse', function () {
        $('#searchCollapse .form-search').focus()
      });

      $('#searchCollapse').on('hidden.bs.collapse', function () {
        $('#searchCollapse .form-search').blur();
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

      $(window).resize(function(){
        if ($(this).width() >= 991) {
          // Disable burger on small desktop.
          if ($('.navbar-collapse.show').length > 0) {
            $('.burger-menu--expanded').each(function(index) {
              $(this).removeClass('burger-menu--expanded');
            });
          }
        }

        if ($(this).width() < 991) {
          if ($('.navbar-collapse.show').length > 0) {
            $('#navbar-main > .container').addClass('burger-menu--expanded');
            $('#navbar-top').addClass('burger-menu--expanded');
          }
        }
      });
    }
  }

})(jQuery, Drupal);
