<?php
    @session_start();
    session_unset();
    session_destroy();

    echo"
        <script>
            alert('Log-out successfully!');
            window.location.href='".$_SERVER['HTTP_REFERER']."';
        </script>
    ";
?>
