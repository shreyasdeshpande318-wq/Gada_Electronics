<?php
require_once 'config.php';

// Handle Registration
if (isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    
    if ($conn->query($sql)) {
        $_SESSION['success'] = "Registration successful! Please login.";
        redirect('login.php');
    } else {
        $_SESSION['error'] = "Registration failed. Username or email already exists.";
        redirect('register.php');
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            if ($user['is_admin']) {
                redirect('admin/dashboard.php');
            } else {
                redirect('index.php');
            }
        } else {
            $_SESSION['error'] = "Invalid password!";
            redirect('login.php');
        }
    } else {
        $_SESSION['error'] = "User not found!";
        redirect('login.php');
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    redirect('index.php');
}
?>