<?php
session_start();
include "../proses/connect.php";

if (!isset($_SESSION['username_smartcafe'])) {
    echo "Session expired. Please log in again.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username_smartcafe'];
    $passwordLama = $_POST['passwordLama'];
    $passwordBaru = $_POST['passwordBaru'];
    $konfirmasiPassword = $_POST['konfirmasiPassword'];

    if ($passwordBaru !== $konfirmasiPassword) {
        echo "Konfirmasi password baru tidak cocok.";
        exit;
    }

    // Ambil data user
    $stmt = $conn->prepare("SELECT password FROM tb_user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password lama
        if (password_verify($passwordLama, $user['password'])) {
            $passwordBaruHash = password_hash($passwordBaru, PASSWORD_BCRYPT);

            // Update password di database
            $updateStmt = $conn->prepare("UPDATE tb_user SET password = ? WHERE username = ?");
            $updateStmt->bind_param("ss", $passwordBaruHash, $username);

            if ($updateStmt->execute()) {
                $_SESSION['error_message'] = 'Sukses';
                header('Location: ../user');
            } else {
                $_SESSION['error_message'] = 'Gagal mengubah password';
                header('Location: ../user');
            }

            $updateStmt->close();
        } else {
            echo "Password lama salah.";
            header('Location: ../user');
        }
    } else {
        echo "User tidak ditemukan.";
        header('Location: ../user');
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>
