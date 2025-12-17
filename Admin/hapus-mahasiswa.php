<?php
require_once "../config.php";

// Amankan ID
$idx = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "DELETE FROM mhs WHERE id = $idx";

if ($db->query($sql)) {
    echo "<script>
        alert('Data berhasil dihapus');
        window.location.href = './?p=mhs';
    </script>";
} else {
    echo "<script>
        alert('Data gagal dihapus');
        window.location.href = './?p=mhs';
    </script>";
}
?>
