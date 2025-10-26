

var title=$('.text-title').text();


$('.form-control').on('keyup change', function() {
    $(this).parsley().validate();
})


$('#addTable').on('click',function(e){
    e.preventDefault();
    $('#formTable').parsley().reset();
    $("#param_table").val('add');
    $('#form-title').text('Tambah Tabel');
    processDone($('#save'),'bi bi-save',' Simpan');
    $('#formTable')[0].reset();
    $('#id_table').val('');
    $('#deskripsi').html('');
    $('.modal-load').hide();
    $("#modalTable").modal('show');
});

$("#saveTable").on('click',function(e) {
    e.preventDefault();
    if($("#formTable").parsley().validate()){
    var param = $(this);
    var form = $('#formTable')[0];
    var form_data = new FormData(form);
    ax_save = $.ajax({
        type    : 'POST',
        data    : form_data,
        contentType : false,
        processData : false,
        cache: false,
        async:true,
        url     : $('#formTable').data('store'),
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
            $("#modalTable").modal('hide');
            location.reload();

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

$(document).on( 'click', '.btn-edit-table', function () {
    $('.modal-load').show();
    $('#form-title').text('Edit Tabel');
    $('#formTable').parsley().reset();
    var id = $(this).data("id");
    $.ajax({
    type    : 'GET',
    data    : {id:id},
    url     : $("#formTable").data('get-data'),
    dataType: 'json',
    success : function(data) {
        $('#id_table').val(data.id);
        $('#param_table').val('edit');
        $("#judul").val(data.result.judul);
        $("#urutan").val(data.result.urutan);
        $("#deskripsi").html(data.result.deskripsi);
        $('.modal-load').hide();
    }
    });

});

$(document).on( 'click', '.btn-delete-table', function () {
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
            url     : '/unduhans/table/' + id,
            success : function(data) {
                Swal.fire('Success!',data.text,'success');
                location.reload();
            },
            error : function(){
                Swal.fire("Error", "There is an error", "error");
            }
        });
    }
    })
});

$('.btn-add-row').on('click',function(e){
    e.preventDefault();
    $('#formRow').parsley().reset();
    $("#param_row").val('add');
    processDone($('#save'),'bi bi-save',' Simpan');
    $('#form-title-row').text('Tambah File');
    $('#formRow')[0].reset();
    $('#id_row').val('');
    $("#unduhan_table_id").val($(this).data('table-id'));
    $('.modal-load').hide();
    $("#modalRow").modal('show');
});

$("#saveRow").on('click',function(e) {
    e.preventDefault();
    if($("#formRow").parsley().validate()){
    var param = $(this);
    var form = $('#formRow')[0];
    var form_data = new FormData(form);
    ax_save = $.ajax({
        type    : 'POST',
        data    : form_data,
        contentType : false,
        processData : false,
        cache: false,
        async:true,
        url     : $('#formRow').data('store'),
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
            $("#modalRow").modal('hide');
            location.reload();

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

$(document).on( 'click', '.btn-edit-row', function () {
    $('.modal-load').show();
    $('#form-title').text('Edit Tabel');
    $('#formRow').parsley().reset();
    var id = $(this).data("id");
    var table_id = $(this).data("table-id");
    $.ajax({
    type    : 'GET',
    data    : {id:id},
    url     : $("#formRow").data('get-data'),
    dataType: 'json',
    success : function(data) {
        $('#id_row').val(data.id);
        $('#param_row').val('edit');
        $("#unduhan_table_id").val(table_id);
        $("#nama").val(data.result.nama);
        $("#link").val(data.result.link);
        $('.modal-load').hide();
    }
    });

});

$(document).on( 'click', '.btn-delete-row', function () {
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
            url     : '/unduhans/row/' + id,
            success : function(data) {
                Swal.fire('Success!',data.text,'success');
                location.reload();
            },
            error : function(){
                Swal.fire("Error", "There is an error", "error");
            }
        });
    }
    })
});

