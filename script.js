// External JavaScript untuk SIM-EVENT
// Menangani konfirmasi penghapusan data peserta tanpa inline JS

document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-hapus');

    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            const namaPeserta = button.getAttribute('data-nama') || 'peserta ini';
            const yakin = window.confirm('Apakah Anda yakin ingin menghapus data peserta "' + namaPeserta + '"?');
            if (!yakin) {
                event.preventDefault();
            }
        });
    });
});
