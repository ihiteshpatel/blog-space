/**
 * main.js
 *
 * Handles the mobile menu toggle, submenu expand/collapse on small
 * screens, and a sticky header on scroll.
 */
(function () {
      'use strict';

      var toggle = document.querySelector('.menu-toggle');
      var menu = document.querySelector('.blog-space-menu');
      var navigation = document.querySelector('.main-navigation');
      var header = document.querySelector('.blog-space-header');

      // Translatable strings are passed from PHP (see class-blogspace-assets.php).
      var l10n = window.BlogSpaceL10n || {
            openMenu: 'Open menu',
            closeMenu: 'Close menu'
      };

      /**
       * Toggle the mobile menu open/closed.
       */
      if (toggle && menu && navigation) {

            // The toggle button morphs into a close (✕) icon once the menu
            // is open and stays visible outside the menu panel, so it
            // doubles as the menu's "close" button for the focus trap.
            var closeButton = toggle;

            toggle.addEventListener('click', function () {
                  var isOpen = menu.classList.toggle('active');

                  navigation.classList.toggle('toggled', isOpen);

                  toggle.setAttribute(
                        'aria-expanded',
                        isOpen ? 'true' : 'false'
                  );

                  toggle.setAttribute(
                        'aria-label',
                        isOpen ? l10n.closeMenu : l10n.openMenu
                  );

                  if (isOpen) {
                        setTimeout(function () {
                              closeButton.focus();
                        }, 100);
                  } else {
                        toggle.focus();
                  }
            });

            /**
             * Trap keyboard focus inside the mobile menu. Listening on
             * `navigation` (rather than just `menu`) is required because
             * the close button (the toggle) lives outside `.blog-space-menu`
             * in the DOM.
             */
            navigation.addEventListener('keydown', function (event) {

                  if (!menu.classList.contains('active')) {
                        return;
                  }

                  if (event.key === 'Escape') {
                        menu.classList.remove('active');
                        navigation.classList.remove('toggled');

                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.setAttribute('aria-label', l10n.openMenu);

                        document.body.classList.remove('bs-menu-open');

                        toggle.focus();

                        return;
                  }

                  if (event.key !== 'Tab') {
                        return;
                  }

                  var menuFocusableElements = menu.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                  );

                  if (!menuFocusableElements.length) {
                        // No focusable items inside the menu; keep focus locked
                        // on the close button.
                        event.preventDefault();
                        closeButton.focus();

                        return;
                  }

                  var firstElement = menuFocusableElements[0];
                  var lastElement = menuFocusableElements[menuFocusableElements.length - 1];

                  if (event.shiftKey) {

                        // Shift + Tab on the first element → Close button
                        if (document.activeElement === firstElement) {
                              event.preventDefault();
                              closeButton.focus();

                              return;
                        }

                        // Shift + Tab from Close button → Last menu item
                        if (document.activeElement === closeButton) {
                              event.preventDefault();
                              lastElement.focus();

                              return;
                        }

                  } else {

                        // Tab from the last menu item → Close button
                        if (document.activeElement === lastElement) {
                              event.preventDefault();
                              closeButton.focus();

                              return;
                        }

                        // Tab from Close button → First menu item
                        if (document.activeElement === closeButton) {
                              event.preventDefault();
                              firstElement.focus();

                              return;
                        }
                  }
            });
      }

      /**
      * On small screens, tapping a parent menu item expands its
      * submenu instead of following the link straight away.
      */
      if (menu) {
            var parentItems = menu.querySelectorAll('.menu-item-has-children > a');

            Array.prototype.forEach.call(parentItems, function (link) {
                  link.addEventListener('click', function (event) {
                        if (window.innerWidth >= 768) {
                              return;
                        }

                        var parentItem = link.parentElement;
                        var submenu = parentItem.querySelector('.sub-menu');

                        if (submenu) {
                              event.preventDefault();
                              parentItem.classList.toggle('menu-item--open');
                              submenu.classList.toggle('sub-menu--open');
                        }
                  });
            });
      }

      /**
      * Add a class to the header once the page has scrolled past it,
      * so it can be styled as a sticky/fixed header via CSS.
      */
      if (header) {
            window.addEventListener('scroll', function () {
                  var scrollTop = window.pageYOffset !== undefined ? window.pageYOffset : document.documentElement.scrollTop;
                  if (scrollTop >= 67) {
                        header.classList.add('is-sticky');
                  } else {
                        header.classList.remove('is-sticky');
                  }
            });
      }
})();