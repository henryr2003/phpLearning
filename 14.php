<?php 
//file handling

$file = "extras/users.txt";

if(file_exists($file)){
    // echo readfile($file);
    $handle = fopen($file, 'r');
    $contents = fread($handle, filesize($file));

    fclose($handle);

    echo $contents;
}

?>