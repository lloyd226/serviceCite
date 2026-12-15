<?php
    //If theres no session, start one
    if (session_status() === PHP_SESSION_NONE) {
        $result = session_start();
    }

?>
