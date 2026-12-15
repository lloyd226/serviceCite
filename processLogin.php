<?php

    //Load db, session and login function
    require_once 'loaddb.php';
    require_once 'session.php';
    require_once 'loginUser.php';

    //Pull in form values
    $email = trim($_POST['username']);
    $password = $_POST['password'];
    $accountType = $_POST['loginType'];

    //Prep sql query vars
    $table = "Members";
    $id = "memberId";
    $name = "memberName";
    if ($accountType == "Organization") {
        $table = "Organizations";
        $id = "orgId";
        $name = "orgName";
    }

    //Pull the exact user from the db
    $sql = "SELECT * FROM $table WHERE email = ? OR $name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    //Verify user info and log them in
    if ($user && password_verify($password, $user['password'])) {

        loginUser($user, $accountType);

        header("Location: index.php");
        exit();
    }

    //Output invalid login if the previous didn't work
    echo "
    <script>
        alert('Invalid email or password');
        window.location.href='login.php';
    </script>";
?>
