<?php
include 'config.php';


#login

if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $get_admin = $conn->prepare("SELECT * FROM `accounts` WHERE `email` = ?");
    $get_admin->bind_param("s", $email);

    if ($get_admin->execute()) {
        $result = $get_admin->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $hashed_password = $row['password']; 

            if (password_verify($password, $hashed_password)) {
                // login success
                $user_id = $row['user_id'];
                $user_type = $row['user_type'];

                $_SESSION['active_login'] = $user_id;

                // ✅ Generate secure token
                $token = bin2hex(random_bytes(32)); // 64-character secure token

                // ✅ Save token in DB
                $update_token = $conn->prepare("UPDATE accounts SET `token` = ? WHERE user_id = ?");
                $update_token->bind_param("ss", $token, $user_id);
                $update_token->execute();

                // ✅ Set cookie for 7 days
                setcookie("remember_token", $token, time() + (7 * 24 * 60 * 60), "/", "", false, true); // httponly

                // ✅ Redirect
                if ($user_type === "Admin") {
                    header('Location: admin');
                } elseif ($user_type === "Staff") {
                    header('Location: staff');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $_SESSION['error'] = "Invalid Email or Password";
                header('Location: index.php');
                exit;
            }
        } else {
            $_SESSION['error'] = "User not Found";
            header('Location: index.php');
            exit;
        }
    } else {
        $_SESSION['error'] = "Technical Error";
        header('Location: index.php');
        exit;
    }
}