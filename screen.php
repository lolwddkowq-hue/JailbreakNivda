<?php
header('Access-Control-Allow-Origin: *');
if(isset($_FILES['file'])) {
    $upload_dir = 'screenshots/';
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $filename = time() . '_' . basename($_FILES['file']['name']);
    $filepath = $upload_dir . $filename;
    
    if(move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
        chmod($filepath, 0644);
        echo 'Screenshot saved: ' . $filename;
    }
}
?>