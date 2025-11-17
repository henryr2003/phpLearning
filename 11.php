<?php 
//sanitize 

if(isset($_POST["submit"])){


    $name = htmlspecialchars($_POST['name']);
    
    //$name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);

//    $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $age = filter_input(INPUT_POST, "age", FILTER_SANITIZE_SPECIAL_CHARS);

    echo $name;
    echo $age;
}

?>

<form action="<?php echo $_SERVER["PHP_SELF"];?>" method="POST">

    <div class="div">
        <label for="name"> Name: </label>
        <input type="text" name="name">
    </div>

    <div class="div">
        <label for="age"> age: </label>
        <input type="text" name="age">
    </div>

    <input type="submit" value="Submit" name="submit">

</form>