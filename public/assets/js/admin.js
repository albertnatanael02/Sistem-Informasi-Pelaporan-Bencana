document.addEventListener('DOMContentLoaded', function () {
    const formEdit = document.getElementById('formEditJenisBencana');
    const inputKategori = document.getElementById('edit_id_kategori');
    const inputNama = document.getElementById('edit_nama_bencana');
    const inputJikaMbg = document.getElementById('edit_jika_mbg');

    document.querySelectorAll('.btn-edit-jenis').forEach(function (btn) {
        btn.addEventListener('click', function () {
            formEdit.action = this.dataset.url;
            inputKategori.value = this.dataset.kategori;
            inputNama.value = this.dataset.nama;
            inputJikaMbg.checked = this.dataset.mbg === '1';
        });
    });
});