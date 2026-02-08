/**
 * Content Management System - Admin JavaScript (DataTables, toasts, etc.)
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Contact: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India - 713147
 * Year: 2026
 * © 2026 RSK World. All rights reserved.
 */

(function() {
    'use strict';
    if (typeof toastr !== 'undefined') {
        toastr.options = { positionClass: 'toast-top-right', closeButton: true, progressBar: true, timeOut: 4000 };
    }
    // Show toast from URL params
    var params = new URLSearchParams(window.location.search);
    if (params.get('toast') === 'saved') toastr.success('Content saved successfully.');
    if (params.get('toast') === 'deleted') toastr.info('Content deleted.');
    if (params.get('toast') === 'duplicated') toastr.success('Content duplicated.');
    if (params.get('toast') === 'bulk') toastr.success('Bulk action applied.');
    if (params.get('toast') === 'uploaded') toastr.success('File uploaded.');
    if (params.get('toast') === 'restored') toastr.success('Revision restored.');

    // DataTables on table with class .datatable
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('.datatable').DataTable({
            order: [[4, 'desc']],
            pageLength: 25,
            columnDefs: [ { orderable: false, targets: [0, -1] } ],
            language: { search: 'Filter:', lengthMenu: 'Show _MENU_' }
        });
    }

    // Confirm delete forms
    document.querySelectorAll('form[data-confirm]').forEach(function(f) {
        f.addEventListener('submit', function(e) {
            if (!confirm(this.getAttribute('data-confirm') || 'Are you sure?')) e.preventDefault();
        });
    });
})();
