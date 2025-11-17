<?php 

    //conditionals

    $age = 20;

    if($age >= 18) {
        echo 'hello';
    }
    else{
        echo 'frog  ';
    }


    $posts = ["hello world"];

    echo !empty($posts) ? $posts[0] : "No post"

?>