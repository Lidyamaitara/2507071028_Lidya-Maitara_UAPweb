document.querySelectorAll('.hapus').forEach(function (link) {
    link.addEventListener('click', function (e) {
        if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
    });
});
