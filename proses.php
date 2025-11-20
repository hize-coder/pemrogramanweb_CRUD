
<?php
include("./koneksi.php");

if (isset($_POST["submit"])) {
    $name = $_POST["nama"];
    $email = $_POST["email"];
    $komentar = $_POST["komentar"];

    $res = mysqli_query($connection, "INSERT INTO buku_tamu (nama, email, komentar, date_created) VALUES ('$name', '$email', '$komentar', NOW())");

    if ($res == 1) {
        echo "Berhasil";
    } else {
        echo "Gagal";
    }
}
?>