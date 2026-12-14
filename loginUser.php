<?php

    require_once 'session.php';

    function loginUser($user, $accountType)
    {
        $start = "member";
        if($accountType == "Organization") {
            $start = "org";
        }
        $_SESSION['loggedIn'] = true;
        $_SESSION['userId'] = $user[$start . 'Id'];
        $_SESSION['name'] = $user[$start . 'Name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['accountType'] = $accountType;
    }
    
?>