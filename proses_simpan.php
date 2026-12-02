
<?php
$conn = mysqli_connect("localhost", "webuser", "sija123", "ujian_dimasfz");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data
$kode = mysqli_real_escape_string($conn, $_POST['kode']);
$kompeten = mysqli_real_escape_string($conn, $_POST['kompeten']);
$nis = mysqli_real_escape_string($conn, $_POST['nis']);
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$tahunangkatan = mysqli_real_escape_string($conn, $_POST['tahunangkatan']);

$filefoto = "";
$uploads_dir = "uploadfoto";

// Proses Upload file
if (isset($_FILES["filefoto"]) && $_FILES["filefoto"]["error"] == 0) {

    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0777, true);
    }

    $tmp_name = $_FILES["filefoto"]["tmp_name"];
    $nm = basename($_FILES["filefoto"]["name"]);

    $filefoto = uniqid() . "_" . $nm;

    $hasil = move_uploaded_file($tmp_name, $uploads_dir . "/" . $filefoto);

    if (!$hasil) {
        die("File gagal diupload");
    }
}

// Memasukkan data ke database
$simdb = "INSERT INTO nama_kelas
          (kode, kompeten, nis, nama, tahunangkatan, filefoto)
          VALUES
          ('$kode', '$kompeten', '$nis', '$nama', '$tahunangkatan', '$filefoto')";

if (mysqli_query($conn, $simdb)) {
    echo "Data sudah tersimpan!";
} else {
    echo "Data gagal disimpan: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
