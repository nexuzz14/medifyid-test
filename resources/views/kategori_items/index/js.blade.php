<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#table').DataTable({
        searching: false,
        order: [[0, 'asc']]
    });
    getData();
});

$('.btn-get-data').click(function () {
    getData();
});

function getData() {
    $('#loading-filter').show();

    let dt = $('#table').DataTable();
    dt.clear().draw();

    $.ajax({
        url: '{{ url("kategori-items/search") }}',
        dataType: 'json',
        data: {
            nama: $('#filter-nama').val(),
            kode: $('#filter-kode').val()
        },
        success: function (res) {
            let data = res.data;

            data.forEach(function (item) {
                let html = `
                    <a href="{{ url('kategori-items/view') }}/${item.id}" class="btn btn-primary btn-sm">View</a>
                    <a href="{{ url('kategori-items/form/edit') }}/${item.id}" class="btn btn-info btn-sm">Edit</a>
                    <a href="{{ url('kategori-items/delete') }}/${item.id}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Delete</a>
                `;

                dt.row.add([
                    item.nama,
                    item.kode,
                    item.items_count, // dari withCount('items') di controller
                    html
                ]).draw(true);
            });

            $('#loading-filter').hide();
        },
        error: function () {
            alert('Terjadi kesalahan server');
            $('#loading-filter').hide();
        }
    });
}
</script>
