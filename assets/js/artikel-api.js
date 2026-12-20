
document.addEventListener('DOMContentLoaded', function () {

    const apiUrl = '/lab10_php_oop/api/artikel.php';

    // Menampilkan daftar artikel (GET).
    const daftarArtikel = document.getElementById('daftar-artikel');

    function tampilkanArtikel() {
        if (!daftarArtikel) return;

        fetch(apiUrl)
            .then(response => response.json())
            .then(result => {
                daftarArtikel.innerHTML = '';

                if (result.success && result.data.length > 0) {
                    result.data.forEach(artikel => {
                        const baris = document.createElement('tr');

                        const kolomId = document.createElement('td');
                        kolomId.textContent = artikel.id;

                        const kolomJudul = document.createElement('td');
                        kolomJudul.textContent = artikel.judul;

                        const kolomIsi = document.createElement('td');
                        kolomIsi.textContent = artikel.isi;

                        const kolomAksi = document.createElement('td');

                        const tombolEdit = document.createElement('button');
                        tombolEdit.textContent = 'Edit';

                        tombolEdit.addEventListener('click', function () {
                            const judulBaru = prompt('Judul baru:', artikel.judul);
                            if (judulBaru === null) return;

                            const isiBaru = prompt('Isi baru:', artikel.isi);
                            if (isiBaru === null) return;

                            if (!judulBaru.trim() || !isiBaru.trim()) {
                                alert('Judul dan isi tidak boleh kosong.');
                                return;
                            }

                            // PUT: Mengubah artikel.
                            fetch(apiUrl, {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id: artikel.id,
                                    judul: judulBaru,
                                    isi: isiBaru
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                alert(data.message);
                                if (data.success) tampilkanArtikel();
                            });
                        });

                        const tombolHapus = document.createElement('button');
                        tombolHapus.textContent = 'Hapus';

                        tombolHapus.addEventListener('click', function () {
                            if (!confirm('Yakin ingin menghapus artikel ini?')) {
                                return;
                            }

                            // DELETE: Menghapus artikel.
                            fetch(apiUrl, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id: artikel.id
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                alert(data.message);
                                if (data.success) tampilkanArtikel();
                            });
                        });

                        kolomAksi.appendChild(tombolEdit);
                        kolomAksi.appendChild(document.createTextNode(' '));
                        kolomAksi.appendChild(tombolHapus);

                        baris.appendChild(kolomId);
                        baris.appendChild(kolomJudul);
                        baris.appendChild(kolomIsi);
                        baris.appendChild(kolomAksi);

                        daftarArtikel.appendChild(baris);
                    });
                } else {
                    daftarArtikel.innerHTML =
                        '<tr><td colspan="4">Belum ada artikel.</td></tr>';
                }
            })
            .catch(error => {
                console.error(error);
                daftarArtikel.innerHTML =
                    '<tr><td colspan="4">Gagal memuat artikel.</td></tr>';
            });
    }

    tampilkanArtikel();

    // POST: Menambahkan artikel.
    const formArtikel = document.getElementById('form-artikel');
    const pesanArtikel = document.getElementById('pesan-artikel');

    if (formArtikel) {
        formArtikel.addEventListener('submit', function (event) {
            event.preventDefault();

            const judul = formArtikel.judul.value.trim();
            const isi = formArtikel.isi.value.trim();

            if (!judul || !isi) {
                pesanArtikel.textContent = 'Judul dan isi wajib diisi.';
                return;
            }

            fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ judul, isi })
            })
            .then(response => response.json())
            .then(result => {
                pesanArtikel.textContent = result.message;

                if (result.success) {
                    formArtikel.reset();
                }
            })
            .catch(error => {
                console.error(error);
                pesanArtikel.textContent = 'Gagal menyimpan artikel.';
            });
        });
    }

});
