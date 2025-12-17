<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config.php";

$error = "";

if (isset($_POST['login'])) {

    if (!isset($db)) {
        die("Koneksi database tidak ditemukan!");
    }

    $username = $db->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password='$password'";

    $query = $db->query($sql);

    if (!$query) {
        die("Query error: " . $db->error);
    }

    if ($query->num_rows == 1) {

        $data = $query->fetch_assoc();

        $_SESSION['id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = $data['level'];

       if ($data['level'] == 'admin') {
    header("Location: ./Admin/index.php");
} elseif ($data['level'] == 'dosen') {
    header("Location: ./Dosen/index.php");
} elseif ($data['level'] == 'mahasiswa') {
    header("Location: ./Mahasiswa/index.php");
}
exit;

    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login SIAKAD</title>
</head>
<body>

<h2>Login SIAKAD</h2>

<?php if ($error): ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

</body>
</html>