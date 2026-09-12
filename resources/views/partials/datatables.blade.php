@php
    $dtSelector = $selector ?? '#list_table';
    $dtAjaxUrl = is_array($ajax ?? null) ? ($ajax['url'] ?? '') : ($ajax ?? '');
    $dtAjaxType = is_array($ajax ?? null) ? ($ajax['type'] ?? 'GET') : 'GET';
    $dtColumns = $columns ?? [];
    $dtOrder = $order ?? null;
    $dtButtons = $buttons ?? (!empty($withButtons) ? ['copy', 'csv', 'excel', 'pdf', 'print'] : []);
    $dtAutoInit = $dtAjaxUrl !== '' && $dtColumns !== [];
@endphp
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
@if(!empty($withButtons))
    @include('partials.datatables_buttons_cdn')
@endif
<script>
    (function ($) {
        if ($.fn.dataTable && $.fn.dataTable.ext) {
            $.fn.dataTable.ext.errMode = 'none';
        }

        window.initDataTable = function (selector, options = {}) {
            const hasButtons = Array.isArray(options.buttons) && options.buttons.length > 0;
            const topLeft = hasButtons
                ? "<'col-12 col-lg-8'<'dt-toolbar-start'Bl>>"
                : "<'col-12 col-md-6'<'dt-toolbar-start'l>>";
            const topRight = hasButtons
                ? "<'col-12 col-lg-4'f>"
                : "<'col-12 col-md-6'f>";

            if ($.fn.dataTable.ext && $.fn.dataTable.ext.classes) {
                $.fn.dataTable.ext.classes.sLengthSelect = 'form-select form-select-sm';
                $.fn.dataTable.ext.classes.sFilterInput = 'form-control form-control-sm';
            }
            if ($.fn.dataTable.Buttons) {
                $.fn.dataTable.Buttons.defaults.dom.container.className = 'dt-buttons btn-group';
                $.fn.dataTable.Buttons.defaults.dom.button.className = 'btn btn-sm btn-primary';
            }

            const userDrawCallback = options.drawCallback;
            delete options.drawCallback;

            const defaults = {
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: false,
                orderClasses: false,
                searchDelay: 400,
                pageLength: 10,
                lengthChange: true,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                dom: "<'row mb-3 align-items-center px-3 pt-3'" + topLeft + topRight + ">" +
                    "rt" +
                    "<'row mt-3 align-items-center px-3 pb-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                language: {
                    lengthMenu: 'Show _MENU_ entries',
                    search: "",
                    searchPlaceholder: "Search...",
                    processing: '',
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                }
            };

            if (userDrawCallback) {
                defaults.drawCallback = userDrawCallback;
            }

            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }

            const settings = $.extend({}, defaults, options);
            if (Array.isArray(settings.columns)) {
                settings.columns = settings.columns.map(function (column) {
                    return $.extend({ defaultContent: '' }, column);
                });
            }

            const table = $(selector).DataTable(settings);
            $(selector).on('error.dt', function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unable to load data',
                        text: 'Please refresh the page and try again.'
                    });
                }
            });
            $(selector).on('processing.dt', function (e, dtSettings, processing) {
                const $card = $(dtSettings.nTableWrapper).closest('.card');
                const $host = $card.length ? $card : $(dtSettings.nTableWrapper);
                let $overlay = $host.children('.card-disabled');
                if (processing) {
                    if (!$overlay.length) {
                        $host.append('<div class="card-disabled"><div class="rm-loader" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                    }
                } else {
                    $overlay.remove();
                }
            });

            return table;
        };

        @if($dtAutoInit)
        $(function () {
            if (typeof jQuery === 'undefined' || !$(@json($dtSelector)).length) {
                return;
            }

            window.initDataTable(@json($dtSelector), {
                ajax: {
                    url: @json($dtAjaxUrl),
                    type: @json($dtAjaxType),
                    @if(!empty($ajaxData) && is_array($ajaxData))
                    data: function (d) {
                        @foreach($ajaxData as $key => $selector)
                        d[@json($key)] = $(@json($selector)).val();
                        @endforeach
                    },
                    @endif
                },
                columns: @json($dtColumns),
                @if(!empty($dtOrder))
                order: @json($dtOrder),
                @endif
                @if(!empty($dtButtons))
                buttons: @json($dtButtons),
                @endif
            });
        });
        @endif
    })(jQuery);
</script>
