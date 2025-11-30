<?php
require_once "../config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM mhs WHERE id='$id'";
    $result = $db->query($sql);

    if ($result) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='./?p=mahasiswa';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.location='./?p=mahasiswa';
              </script>";
    }
} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='./?p=mahasiswa';
          </script>";
}
?>
