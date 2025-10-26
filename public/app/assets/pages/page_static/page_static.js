
var form=$("#form");
var urlStore=form.data('store');
var urlDetail=form.data('detail');
var urlUpdate=form.data('update');
var urlIndex=form.data('index');


const editor = grapesjs.init({
    container: '#gjs',
    fromElement: true,
    storageManager: false,
    plugins: ['gjs-blocks-basic', 'gjs-table-interactive'],
    pluginsOpts: {
        'gjs-blocks-basic': { flexGrid: true },
        'gjs-table-interactive': {
            blockLabel: 'Table',
            blockCategory: 'Basic',
            defaultRows: 4,
            defaultCols: 4
        }
    }
});

editor.on('update', function () {
    localStorage.setItem('myGrapesJsContent', editor.getHtml() + '<style>' + editor.getCss() + '</style>');
});

// Saat load halaman, cek apakah ada draft
const savedData = localStorage.getItem('myGrapesJsContent');
if (savedData) {
    editor.setComponents(savedData);
}

const rte = editor.RichTextEditor;

// Helper untuk tambah tombol
function addBtn(name, icon, cmd) {
  rte.add(name, {
    icon: `<i class="bi ${icon}"></i>`,
    attributes: { title: name },
    result: rte => rte.exec(cmd)
  });
}

// Tombol dasar
addBtn('justifyLeft', 'bi-text-left', 'justifyLeft');
addBtn('justifyCenter', 'bi-text-center', 'justifyCenter');
addBtn('justifyRight', 'bi-text-right', 'justifyRight');
addBtn('orderedList', 'bi-list-ol', 'insertOrderedList');
addBtn('unorderedList', 'bi-list-ul', 'insertUnorderedList');
addBtn('removeFormat', 'bi-eraser', 'removeFormat');





$('.form-control').on('keyup change', function() {
    $(this).parsley().validate();
});


$('#tag').inputTags();

$("#save").on('click', function(e) {
    e.preventDefault();
    
    if($("#form").parsley().validate()) {
        var param = $(this);
        var form = $('form')[0];
        var form_data = new FormData(form);

        // 🔹 Ambil HTML dan CSS dari GrapesJS
        var html = editor.getHtml();
        var css = editor.getCss();

        // 🔹 Gabungkan HTML + CSS ke satu field
        var fullContent = html + '<style>' + css + '</style>';

        // 🔹 Masukkan ke form_data (pastikan ada input name di backend, misalnya "content")
        form_data.append('content', fullContent);

        ax_save = $.ajax({
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            cache: false,
            async: true,
            url: urlStore,
            beforeSend: function() {
                process(param);
            },
            success: function(data) {
                processDone(param, 'bi bi-save', ' Simpan');
                afterSaveOrUpdate();
                Swal.fire({
                    title: "Success!",
                    text: data.text,
                    icon: "success",
                    timer: 2000
                }).then(() => {
                    location.replace(urlIndex);
                });
            },
            error: function (reject) {
                processDone(param, 'bi bi-save', ' Simpan');
                $('#form').parsley().reset();
                if (reject.status === 422) {
                    var data = reject.responseText;
                    var jsonResponse = JSON.parse(data);
                    $.each(jsonResponse.errors, function(key, value) {
                        $('#' + key).parsley().addError('uniqueerror', {
                            message: value[0],
                            updateClass: true
                        });
                    });
                } else {
                    Swal.fire("Error", "There is an error", "error");
                }
            }
        });
    } else {
        return false;
    }
});


$("#update").on('click', function(e) {
    e.preventDefault();
    
    if ($("#form").parsley().validate()) {
        var param = $(this);
        var form = $('form')[0];
        var form_data = new FormData(form);

        // 🔹 Ambil HTML & CSS dari GrapesJS
        var html = editor.getHtml();
        var css = editor.getCss();
        var fullContent = html + '<style>' + css + '</style>';

        // 🔹 Masukkan ke form_data (sesuai nama field di backend)
        form_data.append('content', fullContent);

        ax_save = $.ajax({
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            cache: false,
            async: true,
            url: urlUpdate,
            beforeSend: function() {
                process(param);
            },
            success: function(data) {
                processDone(param, 'bi bi-save', ' Simpan');
                afterSaveOrUpdate();
                Swal.fire({
                    title: "Success!",
                    text: data.text,
                    icon: "success",
                    timer: 2000
                }).then(() => {
                    location.reload();
                });
            },
            error: function(reject) {
                processDone(param, 'bi bi-save', ' Simpan');
                $('#form').parsley().reset();
                if (reject.status === 422) {
                    var data = reject.responseText;
                    var jsonResponse = JSON.parse(data);
                    $.each(jsonResponse.errors, function(key, value) {
                        $('#' + key).parsley().addError('uniqueerror', {
                            message: value[0],
                            updateClass: true
                        });
                    });
                } else {
                    Swal.fire("Error", "There is an error", "error");
                }
            }
        });
    } else {
        return false;
    }
});



function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.fileName = input.files[0].name;
        reader.onload = function(e) {
            $('#image-show').attr('src', e.target.result);
            // $('#file_name').text(e.target.fileName);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$("#file_gambar").on('change',function() {
    readURL(this);
});

function afterSaveOrUpdate() {
    localStorage.removeItem('myGrapesJsContent');
    console.log('Draft GrapesJS dihapus dari localStorage');
}