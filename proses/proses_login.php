<?php
session_start();
include 'connect.php';

// Username dan password default
$default_username = 'abc@abc.com';
$default_password = '123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? htmlentities($_POST['username']) : '';
    $password = isset($_POST['password']) ? htmlentities($_POST['password']) : '';

    if (!empty($username) && !empty($password)) {
        // Periksa username dan password default
        if ($username === $default_username && $password === $default_password) {
            $_SESSION['username_smartcafe'] = $default_username;
            header('Location: ../home'); // Arahkan ke home.php jika login berhasil
            exit;
        }

        // Gunakan prepared statements untuk menghindari SQL Injection
        $stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verifikasi password menggunakan password_verify
            if (password_verify($password, $user['password'])) {
                $_SESSION['username_smartcafe'] = $username;
                header('Location: ../home'); // Arahkan ke home.php jika login berhasil
                exit;
            } else {
                $_SESSION['error_message'] = 'Password salah';
                header('Location: ../login.php'); // Arahkan kembali ke login.php
                exit;
            }
        } else {
            $_SESSION['error_message'] = 'Username tidak ditemukan';
            header('Location: ../login.php');
            exit;
        }

        $stmt->close();
    } else {
        $_SESSION['error_message'] = 'Isi username dan password';
        header('Location: ../login.php');
        exit;
    }
}
?>
