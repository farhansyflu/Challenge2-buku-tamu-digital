
# Challenge 2: Buku Tamu Digital

Penilaian dan masukan terkait tugas


## Penilaian

1. **Keamanan (SECURITY): KRITIS / FAIL**
Kamu meninggalkan pintu rumah terbuka lebar. Ini bukan masalah "best practice" lagi, ini masalah kelalaian.

- **XSS (Cross-Site Scripting) di index.php**:

    `<p><?= $data["pesan"] ?></p>`

    **Vonis**: Kamu mencetak input user mentah-mentah. **Dampak**: Jika saya mengisi buku tamu dengan pesan `<script>window.location='http://situs-malware.com'</script>`, setiap orang yang membuka halaman index.php akan langsung dialihkan atau dibajak browsernya. Solusi: Wajib gunakan `htmlspecialchars($data['pesan'])`.

- **SQL Injection di hapus.php**:

    `mysqli_query($db, "DELETE FROM bukutamu WHERE id = $id");`

    **Vonis**: Di tambah.php kamu sudah benar memakai Prepared Statement `($stmt->prepare)`, tapi di hapus.php kamu malas dan kembali ke Raw Query dengan variabel langsung $id. 
    **Dampak**: Hacker bisa memanipulasi URL menjadi `hapus.php?id=1 OR 1=1` dan menghapus seluruh isi tabel database kamu. Ketidakkonsistenan ini menunjukkan kamu belum paham kenapa prepared statement itu penting.

- **CSRF (Cross-Site Request Forgery)**: Menghapus data menggunakan method **GET** (lewat link `<a>`) adalah dosa besar. Bot Google yang meng-crawl link tersebut bisa tidak sengaja menghapus data, atau orang jahat bisa mengirim link gambar palsu yang memicu penghapusan. Hapus data wajib pakai method POST atau DELETE.

2. **Clean Code & Struktur: BURUK (Spaghetti Code)**
Inline CSS Bencana di index.php: Kamu punya file style.css, tapi index.php kamu penuh dengan sampah visual seperti ini:

`<div style="display: flex; gap:100px; justify-content:center; ...">`

**Vonis**: Ini membuat kode HTML sulit dibaca, sulit dirawat, dan membatalkan fungsi style.css. Jika kamu ingin mengubah desain, kamu harus mengaduk-aduk HTML, bukan CSS. Saran: Pindahkan semua ke class CSS. Jangan malas memberi nama class.

**Penamaan File Menyesatkan**: File bernama tambah.php isinya: koneksi database, fungsi insert, DAN fungsi query (select). Vonis: Ini membingungkan. Orang mengira tambah.php adalah halaman form tambah data. Saran: Namakan file sesuai fungsinya, misal functions.php, config.php, atau db.php.

3. **Logika & Efektivitas: BUGGY**
Logika Copy-Paste Error: Lihat kode ini di index.php:
```
if(kirimPesan($_POST) > 0){
    // Alert BERHASIL
} else {
    // Alert BERHASIL ???
}
```
**Vonis**: Kamu melakukan copy-paste tanpa membaca. Jika pesan gagal dikirim (masuk ke else), user tetap mendapat notifikasi "Pesan berhasil dikirim". Ini menipu user dan mempersulit debugging.

**UX Kuno (Javascript Alert)**: Menggunakan alert() menghentikan proses browser dan terlihat seperti website tahun 2005. Gunakan elemen HTML biasa untuk notifikasi (flash message).


## Feedback

Kalau ada pertanyaan atau masukan, silakan ditanyakan di grup whatsapp.

