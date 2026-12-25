(function () {
    'use strict';

    function directChild(element, selector) {
        return Array.prototype.find.call(element.children, function (child) {
            return child.matches(selector);
        });
    }

    function setupSidebarToolTabs() {
        var group = document.querySelector('.xp-sidebar-tabs-source');
        if (!group || group.classList.contains('xp-sidebar-tabs-group')) {
            return;
        }
        var list = directChild(group, '.sub-menu');
        var panels = list
            ? Array.prototype.filter
                  .call(list.children, function (child) {
                      return child.matches('li');
                  })
                  .slice(0, 2)
            : [];
        if (panels.length !== 2) {
            return;
        }

        var controls = document.createElement('div');
        group.classList.add('xp-sidebar-tabs-group');
        controls.className = 'xp-sidebar-tab-buttons';
        controls.setAttribute('role', 'tablist');
        controls.setAttribute('aria-label', 'Dự đoán và quay thử theo lịch xổ số');

        panels.forEach(function (panel, index) {
            var link = directChild(panel, 'a');
            var button = document.createElement('button');
            var panelId = 'xp-sidebar-tool-panel-' + index;
            var buttonId = panelId + '-tab';
            panel.classList.add('xp-sidebar-tab-panel');
            panel.id = panelId;
            panel.setAttribute('role', 'tabpanel');
            panel.setAttribute('aria-labelledby', buttonId);
            button.type = 'button';
            button.id = buttonId;
            button.textContent = link ? link.textContent.trim() : index ? 'Quay thử' : 'Dự đoán';
            button.setAttribute('role', 'tab');
            button.setAttribute('aria-controls', panelId);
            button.addEventListener('click', function () {
                panels.forEach(function (candidate, candidateIndex) {
                    var active = candidateIndex === index;
                    candidate.hidden = !active;
                    controls.children[candidateIndex].classList.toggle('xp-is-active', active);
                    controls.children[candidateIndex].setAttribute('aria-selected', active ? 'true' : 'false');
                    controls.children[candidateIndex].tabIndex = active ? 0 : -1;
                });
            });
            controls.appendChild(button);
        });
        group.insertBefore(controls, list);
        controls.children[0].click();
    }

    setupSidebarToolTabs();

    var header = document.getElementById('xp-header');

    if (!header) {
        return;
    }

    var menuToggle = header.querySelector('.xp-menu-toggle');
    var submenuToggles = header.querySelectorAll('.xp-submenu-toggle');

    function closeSubmenus(exception) {
        submenuToggles.forEach(function (toggle) {
            if (toggle !== exception) {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.closest('li').classList.remove('xp-is-open');
            }
        });
    }

    menuToggle.addEventListener('click', function () {
        var opening = menuToggle.getAttribute('aria-expanded') !== 'true';
        menuToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
        header.classList.toggle('xp-menu-open', opening);

        if (!opening) {
            closeSubmenus();
        }
    });

    submenuToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var opening = toggle.getAttribute('aria-expanded') !== 'true';
            closeSubmenus(toggle);
            toggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
            toggle.closest('li').classList.toggle('xp-is-open', opening);
        });
    });

    document.addEventListener('click', function (event) {
        if (!header.contains(event.target)) {
            menuToggle.setAttribute('aria-expanded', 'false');
            header.classList.remove('xp-menu-open');
            closeSubmenus();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            menuToggle.setAttribute('aria-expanded', 'false');
            header.classList.remove('xp-menu-open');
            closeSubmenus();
            menuToggle.focus();
        }
    });
})();
