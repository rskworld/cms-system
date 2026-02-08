/**
 * Content Management System - Main JavaScript
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

(function() {
    var key = 'cms_theme_dark';
    function isDark() { return localStorage.getItem(key) === '1'; }
    function applyDark(dark) {
        if (dark) {
            document.documentElement.classList.add('theme-dark');
            document.body.classList.add('theme-dark');
            var icon = document.getElementById('dark-icon');
            if (icon) icon.className = 'fas fa-sun';
        } else {
            document.documentElement.classList.remove('theme-dark');
            document.body.classList.remove('theme-dark');
            var icon = document.getElementById('dark-icon');
            if (icon) icon.className = 'fas fa-moon';
        }
    }
    applyDark(isDark());
})();

document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });

    var darkToggle = document.getElementById('dark-mode-toggle');
    var darkIcon = document.getElementById('dark-icon');
    var key = 'cms_theme_dark';
    function isDark() { return localStorage.getItem(key) === '1'; }
    function applyDark(dark) {
        if (dark) {
            document.documentElement.classList.add('theme-dark');
            document.body.classList.add('theme-dark');
            if (darkIcon) darkIcon.className = 'fas fa-sun';
        } else {
            document.documentElement.classList.remove('theme-dark');
            document.body.classList.remove('theme-dark');
            if (darkIcon) darkIcon.className = 'fas fa-moon';
        }
    }
    if (darkToggle) {
        darkToggle.addEventListener('click', function() {
            var next = !isDark();
            localStorage.setItem(key, next ? '1' : '0');
            applyDark(next);
        });
    }
});
