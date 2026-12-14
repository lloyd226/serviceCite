<?php
    if (session_status() === PHP_SESSION_NONE) {
//         if (headers_sent($file, $line)) {
//     die("Headers already sent in $file on line $line");
// }
        $result = session_start();
    }

?>