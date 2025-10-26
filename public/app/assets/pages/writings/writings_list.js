var urlList=$('#table').data('list');
var urlIndex=$('#table').data('url');
let kategoriData=$('#kategori_data').data('list');

var table;
table = $('#table').DataTable({
    scrollCollapse: true,
    autoWidth: false,
    responsive: true,
    "scrollX": true,
    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
    "language": {
        "info": "_START_-_END_ of _TOTAL_ entries",
        searchPlaceholder: "Search"
    },
    "destroy": true,
    "processing": true,
    "serverSide": true,
    "stateSave": true,
    ajax: urlList,
    columns: [
    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
    {data: 'file_gambar', name: 'file_gambar'},
    {data: 'title', name: 'title'},
    {data: 'kategori', name: 'kategori'},
    {data: 'status', name: 'status'},
    {data: 'published_at', name: 'published_at'},
    {data: 'action', name: 'action', orderable: false, searchable: false},
    ],
    "columnDefs": [
    {
        "targets": "datatable-nosort",
        "orderable": false,
    },
    ],
    dom: "<'row mb-2'<'col-md-2'l><'col-md-6'<'custom-filter-kategori'>>" +
    "<'col-md-4'f>>" +
    "<'row'<'col-md-12'tr>>" +
    "<'row'<'col-md-6'i><'col-md-6'p>>",
    initComplete: function () {
    let kategoriVal = localStorage.getItem("filterKategori") || "";

    let selectKategori = `<div class="d-flex justify-content-center align-items-center"><span class="me-3">Filter</span> <select class="form-select w-100" id="filter-kategori">`;
    selectKategori+=`<option value="">Semua Kategori</option>`;
    kategoriData.forEach(kategori => {
        selectKategori += `<option value="${kategori.kategori}">${kategori.kategori}</option>`;
    });
    selectKategori += `</select></div>`;
    $('.custom-filter-kategori').html(selectKategori);
    


        // Set nilai filter yang tersimpan
    $('#filter-kategori').val(kategoriVal);

    // Filter berdasarkan nilai yang tersimpan
    if (kategoriVal) table.column(3).search(kategoriVal).draw();

    $('#filter-kategori').on('change', function () {
        let value = $(this).val();
        localStorage.setItem("filterKategori", value);
        table.column(3).search(value).draw();
    });

    }

});

$(document).on( 'click', '.delete', function () {
    var id = $(this).data("id");
    Swal.fire({
    title: 'Are you sure?',
    text: "This record and it`s details will be permanantly deleted!",
    icon: "warning",
    allowOutsideClick: false,
    showCancelButton: true,
    showLoaderOnConfirm: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Delete',
    cancelButtonText: 'No'
    }).then((result) => {
    if (result.value) {
        $.ajax({
            type    : 'DELETE',
            url     : urlIndex+'/'+id,
            success : function(data) {
                Swal.fire('Success!',data.text,'success');
                table.ajax.reload( null, false );
            },
            error : function(){
                Swal.fire("Error", "There is an error", "error");
            }
        });
    }
    })
});

