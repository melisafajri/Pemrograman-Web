<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - AJAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Data Mahasiswa</h2>

    <form id="formMahasiswa" class="mb-4">
        <input type="hidden" name="id" id="id">
        <div class="row">
            <div class="col-md-3">
                <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" required>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="nim" id="nim" placeholder="NIM" required>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="jurusan" id="jurusan" placeholder="Jurusan" required>
            </div>
            <div class="col-md-3">
                <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100" id="btnSubmit">Simpan</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="result"></tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    loadData();

    $('#formMahasiswa').submit(function(e) {
        e.preventDefault();
        saveData();
    });
});

function loadData() {
    $.ajax({
        url: '<?= base_url('mahasiswa/getData') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let html = '';
            if (Array.isArray(response) && response.length > 0) {
                response.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nama}</td>
                            <td>${item.nim}</td>
                            <td>${item.jurusan}</td>
                            <td>${item.email}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editData(${item.id})">Edit</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteData(${item.id})">Hapus</button>
                            </td>
                        </tr>`;
                });
            } else {
                html = `<tr><td colspan="6" class="text-center">Tidak ada data mahasiswa</td></tr>`;
            }
            $('#result').html(html);
        },
        error: function() {
            $('#result').html(`<tr><td colspan="6" class="text-center text-danger">Gagal memuat data</td></tr>`);
        }
    });
}

function saveData() {
    let id = $('#id').val();
    let url = id ? '<?= base_url('mahasiswa/update/') ?>' + id : '<?= base_url('mahasiswa/save') ?>';

    $.ajax({
        url: url,
        type: 'POST',
        data: $('#formMahasiswa').serialize(),
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                alert(response.message);
                $('#formMahasiswa')[0].reset();
                $('#id').val('');
                loadData();
            } else {
                alert(response.message || 'Terjadi kesalahan');
                if (response.errors) {
                    console.log(response.errors);
                }
            }
        }
    });
}

function editData(id) {
    $.get('<?= base_url('mahasiswa/getData') ?>', function(data) {
        let mahasiswa = data.find(item => item.id == id);
        if (mahasiswa) {
            $('#id').val(mahasiswa.id);
            $('#nama').val(mahasiswa.nama);
            $('#nim').val(mahasiswa.nim);
            $('#jurusan').val(mahasiswa.jurusan);
            $('#email').val(mahasiswa.email);
            $('#alamat').val(mahasiswa.alamat || '');
        }
    });
}

function deleteData(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        $.ajax({
            url: '<?= base_url('mahasiswa/delete/') ?>' + id,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    alert(response.message);
                    loadData();
                }
            }
        });
    }
}
</script>
</body>
</html>