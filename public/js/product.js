$(function() {
    let table = $('#products-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: $('#products-table').data('url'), // Use data attribute for URL
            data: function(d) {
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'sku', name: 'sku' },
            { data: 'quantity', name: 'quantity' },
            { data: 'price', name: 'price' },
            { data: 'is_active', name: 'is_active' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ]
    });

    // Filter button
    $('#filter').click(function() {
        table.draw();
    });

    // Reset button
    $('#reset').click(function() {
        $('#start_date').val('');
        $('#end_date').val('');
        table.draw();
    });
});
