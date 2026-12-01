
// Konfirmasi sebelum menghapus data
document.querySelectorAll('.hapus').forEach(function(link) {
    link.addEventListener('click', function(event) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            event.preventDefault();
        }
    });
});

// Validasi jumlah pembayaran
document.querySelectorAll('input[name="jumlah"]').forEach(function(input) {
    input.addEventListener('input', function() {
        if (Number(this.value) < 0) {
            this.value = 0;
        }
    });
});
