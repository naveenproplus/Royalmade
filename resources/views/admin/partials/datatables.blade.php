<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
@if(!empty($withButtons))
    @include('admin.partials.datatables_buttons_cdn')
@endif
<script>
    (function ($) {
        const centerStatusActionColumns = (tableElement) => {
            const $table = $(tableElement);
            if (!$table.length) return;

            const targetIndexes = [];
            $table.find('thead th').each(function (index) {
                const label = ($(this).text() || '').trim().toLowerCase();
                if (label === 'status' || label === 'action' || label === 'actions' || label === 'view') {
                    targetIndexes.push(index);
                }
            });

            targetIndexes.forEach((index) => {
                $table.find('thead th').eq(index).addClass('text-center');
                $table.find('tbody tr').each(function () {
                    $(this).find('td').eq(index).addClass('text-center');
                });
            });
        };

        window.initAdminDataTable = function (selector, options = {}) {
            const hasButtons = Array.isArray(options.buttons) && options.buttons.length > 0;
            const baseDom = "<'row mb-3 align-items-center px-3 pt-3'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
                "rt" +
                "<'row mt-3 align-items-center px-3 pb-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";

            const userDrawCallback = options.drawCallback;

            const defaults = {
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                dom: hasButtons ? baseDom : "rt<'row mt-3 align-items-center px-3 pb-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                language: {
                    search: "",
                    searchPlaceholder: "Search...",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                drawCallback: function () {
                    centerStatusActionColumns(this.api().table().node());
                    if (typeof userDrawCallback === 'function') {
                        userDrawCallback.apply(this, arguments);
                    }
                }
            };

            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }

            return $(selector).DataTable($.extend(true, {}, defaults, options));
        };
    })(jQuery);
</script>
