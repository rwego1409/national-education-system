@props([
    'id',
    'exportTitle' => 'Data Export',
    'order' => [0, 'asc'],
    'pageLength' => 25,
    'searchPlaceholder' => 'Search records...',
])

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
        
        <style>
            /* Modern DataTable Styling */
            .dataTables_wrapper {
                padding: 0 !important;
            }
            
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_processing,
            .dataTables_wrapper .dataTables_paginate {
                color: #4b5563;
                font-size: 0.875rem;
            }
            
            /* Toolbar with export buttons */
            .dataTables_wrapper .dt-buttons {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
            }
            
            .dataTables_wrapper .dt-button {
                background: linear-gradient(to bottom right, #14b8a6, #0d9488) !important;
                color: white !important;
                border: none !important;
                padding: 0.5rem 1rem !important;
                border-radius: 0.5rem !important;
                font-size: 0.875rem !important;
                font-weight: 500 !important;
                cursor: pointer !important;
                transition: all 0.2s !important;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
            }
            
            .dataTables_wrapper .dt-button:hover {
                background: linear-gradient(to bottom right, #0d9488, #0f766e) !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
                transform: translateY(-1px);
            }
            
            .dataTables_wrapper .dt-button:active {
                transform: translateY(0);
            }
            
            /* Search input */
            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                padding: 0.5rem 1rem;
                margin-left: 0.5rem;
                font-size: 0.875rem;
                transition: all 0.2s;
            }
            
            .dataTables_wrapper .dataTables_filter input:focus {
                outline: none;
                border-color: #14b8a6;
                box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
            }
            
            /* Length selector */
            .dataTables_wrapper .dataTables_length select {
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                padding: 0.5rem;
                margin: 0 0.5rem;
                font-size: 0.875rem;
            }
            
            .dataTables_wrapper .dataTables_length select:focus {
                outline: none;
                border-color: #14b8a6;
                box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
            }
            
            /* Table styling */
            table.dataTable {
                border-collapse: separate !important;
                border-spacing: 0 0.5rem !important;
                width: 100% !important;
            }
            
            table.dataTable thead th {
                background: linear-gradient(to bottom, #f9fafb, #f3f4f6) !important;
                border: none !important;
                padding: 1rem !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                font-size: 0.75rem !important;
                letter-spacing: 0.05em !important;
                color: #374151 !important;
            }
            
            table.dataTable thead th:first-child {
                border-top-left-radius: 0.5rem;
                border-bottom-left-radius: 0.5rem;
            }
            
            table.dataTable thead th:last-child {
                border-top-right-radius: 0.5rem;
                border-bottom-right-radius: 0.5rem;
            }
            
            table.dataTable tbody tr {
                background: white;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
                border-radius: 0.5rem;
                transition: all 0.2s;
            }
            
            table.dataTable tbody tr:hover {
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                transform: translateY(-1px);
                background: #f0fdfa;
            }
            
            table.dataTable tbody td {
                border: none !important;
                padding: 1rem !important;
                vertical-align: middle !important;
            }
            
            table.dataTable tbody td:first-child {
                border-top-left-radius: 0.5rem;
                border-bottom-left-radius: 0.5rem;
            }
            
            table.dataTable tbody td:last-child {
                border-top-right-radius: 0.5rem;
                border-bottom-right-radius: 0.5rem;
            }
            
            /* Pagination */
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                border: 1px solid #d1d5db !important;
                background: white !important;
                color: #374151 !important;
                padding: 0.5rem 0.75rem !important;
                margin: 0 0.25rem !important;
                border-radius: 0.375rem !important;
                transition: all 0.2s !important;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #f9fafb !important;
                border-color: #14b8a6 !important;
                color: #14b8a6 !important;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: linear-gradient(to bottom right, #14b8a6, #0d9488) !important;
                color: white !important;
                border-color: #0d9488 !important;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
                opacity: 0.5;
                cursor: not-allowed !important;
            }
            
            /* Column filters in header */
            table.dataTable thead th input {
                width: 100%;
                padding: 0.375rem 0.5rem;
                margin-top: 0.5rem;
                font-size: 0.75rem;
                border: 1px solid #d1d5db;
                border-radius: 0.375rem;
                background: white;
            }
            
            table.dataTable thead th input:focus {
                outline: none;
                border-color: #14b8a6;
                box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.1);
            }
            
            /* Info text */
            .dataTables_wrapper .dataTables_info {
                padding-top: 1rem;
                color: #6b7280;
            }
            
            /* Processing indicator */
            .dataTables_wrapper .dataTables_processing {
                background: white;
                border: 1px solid #14b8a6;
                color: #14b8a6;
                border-radius: 0.5rem;
                padding: 1rem 2rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .dataTables_wrapper .dt-buttons {
                    width: 100%;
                }
                
                .dataTables_wrapper .dt-button {
                    flex: 1;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    @endpush>
@endonce

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableEl = $('#{{ $id }}');
            if (!tableEl.length) return;

            const table = tableEl.DataTable({
                responsive: true,
                pageLength: {{ $pageLength }},
                order: {!! json_encode($order) !!},
                columnDefs: [
                    { targets: '.no-export', orderable: false, searchable: false, className: 'no-export' }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "{{ $searchPlaceholder }}",
                    lengthMenu: "Show _MENU_",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No entries available",
                    infoFiltered: "(filtered from _MAX_ total)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next »",
                        previous: "« Prev"
                    },
                    zeroRecords: "No matching records found"
                },
                dom: '<"flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-4"<"flex items-center gap-2"lB><"flex-1"f>>rt<"flex flex-col md:flex-row items-center justify-between gap-4 mt-4"ip>',
                buttons: [
                    { 
                        extend: 'copyHtml5', 
                        text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg> Copy',
                        className: 'dt-button',
                        title: '{{ $exportTitle }}',
                        exportOptions: { columns: ':not(.no-export)' }
                    },
                    { 
                        extend: 'csvHtml5', 
                        text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> CSV',
                        className: 'dt-button',
                        title: '{{ $exportTitle }}',
                        exportOptions: { columns: ':not(.no-export)' }
                    },
                    { 
                        extend: 'excelHtml5', 
                        text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Excel',
                        className: 'dt-button',
                        title: '{{ $exportTitle }}',
                        exportOptions: { columns: ':not(.no-export)' }
                    },
                    { 
                        extend: 'pdfHtml5', 
                        text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> PDF',
                        className: 'dt-button',
                        title: '{{ $exportTitle }}',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: { columns: ':not(.no-export)' }
                    },
                    { 
                        extend: 'print', 
                        text: '<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Print',
                        className: 'dt-button',
                        title: '{{ $exportTitle }}',
                        exportOptions: { columns: ':not(.no-export)' }
                    },
                ],
                initComplete: function () {
                    // Column filters removed to fix header display issues
                    // Global search in toolbar is sufficient
                }
            });
        });
    </script>
@endpush
