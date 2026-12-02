
<?php
// Bagian validasi dan form input
$kode = $kompeten = $nis = $nama = $tahunangkatan = $File = "";
$kompetenErr = "";

$daftar_kode = ["K01", "K02", "K03", "K04", "K05"];

$daftar_jurusan = ["SIJA", "RPL", "TKJ", "TP", "TFLM", "TOI", "DPIB", "DKV", "TKR"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST['kompeten'])) {
        $kompetenErr = "Kompetensi belum diisi";
    } else {
        $kompeten = trim($_POST['kompeten']);
    }

    $kode = trim($_POST['kode']);
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $tahunangkatan = trim($_POST['tahunangkatan']);

    // Menangkap file foto
    if (isset($_FILES["filefoto"]) && $_FILES["filefoto"]["error"] == 0) {
        $File = basename($_FILES["filefoto"]["name"]);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data</title>
</head>
<body>

    <form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

        Masukkan Kode:
        <select name="kode">
            <option value="">-- Pilih Kode --</option>
            <?php foreach ($daftar_kode as $item): ?>
                <option value="<?= $item ?>"><?= $item ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        Masukkan Kompetensi:
        <select name="kompeten">
            <option value="">-- Pilih Jurusan --</option>
            <?php foreach ($daftar_jurusan as $item): ?>
                <option value="<?= $item ?>"><?= $item ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        Masukkan NIS:
        <input type="text" name="nis">
        <br><br>

        Masukkan Nama:
        <input type="text" name="nama">
        <br><br>

        Masukkan Tahun Angkatan:
        <input type="text" name="tahunangkatan">
        <br><br>

        Select image to upload:
        <input type="file" name="filefoto" id="filefoto">
        <br><br>

        <input type="submit" name="submit" value="Simpan Data">

    </form>

</body>
</html>
