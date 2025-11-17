
<?php
session_start();
if(isset($_POST["submit"])){


    $username = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    
    //$name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);

//    $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if($username == "john" && $password == "password"){
        $_SESSION["username"] = $username;
        header("Location: /php-crash/extras/dashboard.php");
    }
    else{
        echo "Incorrect login";
    }
    // echo $name;
    // echo $age;
}

?>

<form action="<?php echo $_SERVER["PHP_SELF"];?>" method="POST">

    <div class="div">
        <label for="username"> Username: </label>
        <input type="text" name="name">
    </div>

    <div class="div">
        <label for="password"> Password: </label>
        <input type="password" name="password">
    </div>

    <input type="submit" value="Submit" name="submit">

</form>