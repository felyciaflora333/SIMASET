// Tampilkan pesan melalui SweetAlert2. Fallback aman jika CDN gagal dimuat.
function showMessage(message) {
    if (window.Swal) {
        return Swal.fire({
            icon: message.icon,
            title: message.icon === 'success' ? 'Berhasil!' : 'Terjadi kesalahan',
            text: message.text,
            confirmButtonColor: '#146c61'
        });
    }
    window.alert(message.text);
}

// Konfirmasi sebelum POST penghapusan dilakukan.
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', async event => {
        event.preventDefault();
        let confirmed;
        if (window.Swal) {
            const result = await Swal.fire({
                icon: 'warning',
                title: 'Hapus data ini?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#b4233b',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true
            });
            confirmed = result.isConfirmed;
        } else {
            confirmed = window.confirm('Hapus data ini?');
        }
        if (confirmed) form.submit();
    });
});
