

var title=$('.text-title').text();
var form=$("#form");
var urlStore=form.data('store');
var urlDetail=form.data('detail');
var urlUpdate=form.data('update');
var urlIndex=form.data('index');
var urlGetData=form.data('get-data');
var urlList=$('#table').data('list');


$('.form-control').on('keyup change', function() {
    $(this).parsley().validate();
})

var table;
table = $('#table').DataTable({
    scrollCollapse: true,
    autoWidth: false,
    responsive: false,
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
    {data: 'file_gambar', name: 'file_gambar',className:'text-center'},
    {data: 'jenis', name: 'jenis'},
    {data: 'nama', name: 'nama'},
    {data: 'deskripsi', name: 'deskripsi'},
    {data: 'link', name: 'link'},
    {data: 'action', name: 'action', orderable: false, searchable: false},
    ],
    "columnDefs": [
        {
            "targets": "datatable-nosort",
            "orderable": false,
        },
    ],
    dom: "<'row mb-2'<'col-md-3'l><'col-md-5'<'custom-filter-jenis'>>" +
             " <'col-md-4'f>>" +
             "<'row'<'col-md-12'tr>>" +
             "<'row'<'col-md-6'i><'col-md-6'p>>",
        initComplete: function () {
            let jenisVal = localStorage.getItem("filterJenis") || "";

            let selectJenis = `<div class="d-flex justify-content-center align-items-center"><span class="me-3">Filter</span> <select class="form-select w-100" id="filter-jenis">`;
            selectJenis+=`<option value="">Semua Kolaborator</option>`;
            selectJenis+=`<option value="lembaga">Kolaborator Lembaga</option>`;
            selectJenis+=`<option value="individu">Kolaborator Individu</option>`;
            selectJenis += `</select></div>`;
            $('.custom-filter-jenis').html(selectJenis);
            
           
             $('#filter-jenis').val(jenisVal);
             // Filter berdasarkan nilai yang tersimpan
             if (jenisVal) table.column(2).search(jenisVal).draw();

             $('#filter-jenis').on('change', function () {
                let value = $(this).val();
                localStorage.setItem("filterJenis", value);
                table.column(2).search(value).draw();
            });

        }


});


$('#add').on('click',function(e){
    e.preventDefault();
    $('#form').parsley().reset();
    $("#param").val('add');
    $('#form-title').text('Tambah '+title);
    processDone($('#save'),'bi bi-save',' Simpan');
    $('#form')[0].reset();
    $('#id').val('');
    $('#file_gambar').attr('src', '');
    $('.modal-load').hide();
    $("#modal").modal('show');
});

$("#save").on('click',function(e) {
    e.preventDefault();
    if($("#form").parsley().validate()){
    var param = $(this);
    var form = $('form')[0];
    var form_data = new FormData(form);
    ax_save = $.ajax({
        type    : 'POST',
        data    : form_data,
        contentType : false,
        processData : false,
        cache: false,
        async:true,
        url     : urlStore,
        beforeSend: function() {
            process(param);
        },
        success : function(data) {
        processDone(param,'bi bi-save',' Simpan');
        Swal.fire({
                title: "Success!",
                text: data.text,
                icon: "success",
                timer: 2000
        }).then((result) => {
            $("#modal").modal('hide');
            table.ajax.reload( null, false );

        });
        },
        error: function (reject) {
            processDone(param,'bi bi-save',' Simpan');
            $('#form').parsley().reset();
            if( reject.status === 422 ) {
                var data=reject.responseText;
                var jsonResponse = JSON.parse(data);
                $.each( jsonResponse.errors, function( key, value) {
                    $('#'+key).parsley().addError('uniqueerror', {message: value[0], updateClass: true});
                });
            }else{
                Swal.fire("Error", "There is an error", "error");
            }
        }
    });
    }else {
    return false();
    }

});

$(document).on( 'click', '.edit', function () {
    $('.modal-load').show();
    $('#form-title').text('Edit '+title);
    $('#form').parsley().reset();
    var id = $(this).data("id");
    $.ajax({
    type    : 'GET',
    data    : {id:id},
    url     : urlGetData,
    dataType: 'json',
    success : function(data) {
        $('#id').val(data.id);
        $('#param').val('edit');
        $("#nama").val(data.result.nama);
        $("#jenis").val(data.result.jenis);
        $("#link").val(data.result.link);
        $("#deskripsi").html(data.result.deskripsi);
        $('#file_gambar').attr('src', '');
        $('.modal-load').hide();
    }
    });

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

