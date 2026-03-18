/**
 * Re-Initialize Script untuk Navigasi
 * File ini untuk memastikan semua event listener di-reinitialize setelah page load
 */

// Function untuk reinitialize semua event listeners
function reinitializePageActions() {
    console.log('Reinitializing page actions...');

    // Reinitialize navigation
    if (typeof x_navigation === 'function') {
        x_navigation();
    }

    // Reinitialize content resize
    if (typeof page_content_onresize === 'function') {
        page_content_onresize();
    }

    // Reinitialize navigation resize
    if (typeof x_navigation_onresize === 'function') {
        x_navigation_onresize();
    }

    // Reinitialize DataTables if exists
    if (typeof $.fn.dataTable !== 'undefined') {
        $('.datatable').each(function () {
            if (!$.fn.DataTable.isDataTable(this)) {
                $(this).DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                    }
                });
            }
        });
    }

    // Reinitialize iCheck if exists
    if (typeof $.fn.iCheck !== 'undefined') {
        $('.icheckbox, .iradio').each(function () {
            $(this).iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue'
            });
        });
    }

    console.log('Page actions reinitialized successfully');
}

// Auto-reinitialize saat window fully loaded
$(window).on('load', function () {
    setTimeout(function () {
        reinitializePageActions();
    }, 500);
});

// Reinitialize saat navigasi berubah (untuk AJAX navigation jika ada)
$(document).on('shown.bs.tab', 'a[data-toggle="tab"]', function (e) {
    reinitializePageActions();
});

// Reinitialize setelah modal/panel update
$(document).on('hidden.bs.modal shown.bs.modal', function () {
    setTimeout(function () {
        reinitializePageActions();
    }, 300);
});

// Export function untuk dipanggil manual jika perlu
window.reinitializePageActions = reinitializePageActions;
