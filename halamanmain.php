<?php
if (isset($_GET['kompeten'])) {
    $kompeten = $_GET['kompeten'];
} else {
    $kompeten = "SIJA";
}
?>

<HTML>
  <HEAD>
    <TITLE>Latihan6 HTML</TITLE>
  </HEAD>
<BODY>

<table border="1" cellspacing="0" width="80%">
<tr>
  <td colspan="2" height="70" align="center" bgcolor="white">
    BANNER GAMBAR
  </td>
</tr>
<tr>
  <td width="180" height="220" bgcolor="white" valign="top">
    <p align="center">
      <a href="halamanmain.php?kompeten=SIJA">SIJA</a><br>
      <a href="halamanmain.php?kompeten=TKJ">TKJ</a><br>
      <a href="halamanmain.php?kompeten=RPL">RPL</a><br>
      <a href="halamanmain.php?kompeten=DKV">DKV</a>
    </p>
  </td>
  <td valign="top" align="center" style="padding: 20px;">
    <?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $database = "ujian_dimasfz";

    $link = mysqli_connect($host, $user, $pass, $database);

    if ($link->connect_error) {
        die("Connection failed: " . $link->connect_error);
    }

    if (isset($_GET['kompeten']) && $_GET['kompeten'] !== "") {
        $kompeten = mysqli_real_escape_string($link, $_GET['kompeten']);
        $sql = "SELECT * FROM nama_kelas WHERE kompeten = '$kompeten'";
    } else {
        $sql = "SELECT * FROM nama_kelas";
    }

    if ($result = mysqli_query($link, $sql)) {
        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellspacing='0' cellpadding='5'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompeten/th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahunangkatan</th>";
                echo "<th>filefoto</th>";
            echo "</tr>";

            while ($row = mysqli_fetch_array($result)) {
                $foto = !empty($row['file_foto']) ? basename($row['file_foto']) : "";

                echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['no']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['kompeten']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tahunangkatan']) . "</td>";
                    echo "<td>" . ($foto !== "" ? "<img src='new/" . rawurlencode($foto) . "' width='70'>" : "") . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Data kosong.";
        }
        mysqli_free_result($result);
    }

    mysqli_close($link);
    ?>
  </td>
</tr>
</table>

<br>

</BODY>
</HTML>