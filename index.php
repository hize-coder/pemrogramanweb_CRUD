<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Buku Tamu</title>
</head>

<style>
    .table th,
    td {
        border: 1px solid black;
        padding: 12px 16px;
    }
</style>

<body>
    <?php
    include("./koneksi.php");

    if (isset($_POST['delete'])) {
        $hapus = mysqli_query($connection, "DELETE FROM tamu WHERE id=$_POST[delete]");
        if ($hapus) {
            header("Location: index.php");
        } else {
            echo "data gagal dihapus";
        }
    }
    ?>

    <div style="height: 100vh; width: 100%;">
        <div style="width: 100%; max-width: 800px; display: flex; flex-direction: column; gap: 16px; margin: 0 auto;">
            <a style="margin-bottom: 24px;" href="create.php"> Tambah Data</a>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Buku</th>
                        <th>Email</th>
                        <th>Komentar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($connection, "SELECT * FROM tamu");

                    while ($data = mysqli_fetch_array($res)) {
                    ?>
                        <tr>
                            <td><?php echo $data["id"] ?></td>
                            <td><?php echo $data["nama"] ?></td>
                            <td><?php echo $data["email"] ?></td>
                            <td><?php echo $data["komentar"] ?></td>
                            <td style="display:  flex; gap: 8px;"><a href="edit.php?id=<?php echo $data["id"] ?>">Edit</a>
                                <form method="post">
                                    <button type="submit" name="delete" value="<?php echo $data["id"] ?>">Hapus</button>
                                </form>
                            </td>
                        </tr>

                    <?php
                    }



                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>