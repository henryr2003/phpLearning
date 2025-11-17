<?php 


setcookie("name", "Brad", time() + 86400 * 30);

if (isset($_COOKIE["name"])){
 
    printf("<h1> Hello %s </h1>", $_COOKIE["name"]);
}



setcookie("name")


// sessions 


?>


