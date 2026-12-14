<?php

    require_once 'loaddb.php';
    require_once 'session.php';
    require_once 'loginUser.php';

    $email = trim($_POST['username']);
    $password = $_POST['password'];
    $accountType = $_POST['loginType'];
    $table = "Members";
    $id = "memberId";
    $name = "memberName";
    if ($accountType == "Organization") {
        $table = "Organizations";
        $id = "orgId";
        $name = "orgName";
    }

    $sql = "SELECT * FROM $table WHERE email = ? OR $name = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        loginUser($user, $accountType);

        header("Location: index.php");
        exit();
    }

    echo "
    <script>
        alert('Invalid email or password');
        window.location.href='login.php';
    </script>";
?>