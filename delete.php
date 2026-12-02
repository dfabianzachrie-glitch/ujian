<?php
/* Attempt MySQL server connection. Assuming you are running MySQL
server with default setting (user: 'root' with no password) */

$host="localhost";
$user="webuser";
$pass="sija123";
$database="ujian_dimasfz";

$link = mysqli_connect($host, $user, $pass, $database);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Attempt delete query execution
$sql = "DELETE FROM nama_kelas WHERE no='$_GET[pilno]' ";

if(mysqli_query($link, $sql)){
    echo "Nice Data Berhasil Di Hapus";
} else{
    echo "ERROR: Gabisa di apus karena ada kesalahan $sql. " . mysqli_error($link);
}

// Close connection
mysqli_close($link);
?>
