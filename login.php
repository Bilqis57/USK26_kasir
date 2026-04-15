<?php
session_start();

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'koneksi.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    if(empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi!";
    } else {
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $hasil = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($hasil) > 0) {
            $data = mysqli_fetch_assoc($hasil);
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['level']   = $data['level'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login Kasir</title></head>
<body>

<h2>Login Kasir</h2>

<?php if($error != '') { ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" action="">
    <table>
        <tr>
            <td>Username</td>
            <td>: <input type="text" name="username"></td>
        </tr>
        <tr>
            <td>Password</td>
            <td>: <input type="password" name="password"></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Login</button></td>
        </tr>
    </table>
</form>

</body>
</html>