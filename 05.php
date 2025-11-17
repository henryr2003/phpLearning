<?php 
    // 5, 6, 7
    $hex = [
        'red' => '#f00',
        'green' => '#0f0',
        'blue' => '#00f',
    ];

    foreach($hex as $key => $color){
        echo "$key is $color" . '<br>';
    }

    $subtract = fn($n1, $n2) => $n1 - $n2;

    echo $subtract(5,4) . '<br>' ;


    $fruits = ["apple", "orange", "kiwi"];

    var_dump(in_array("mango", $fruits) );

    array_push($fruits, "mango", "pear");

    print_r($fruits);
    var_dump(in_array("mango", $fruits) );

    echo '<br>';

    $arr1 = [1,2,3];
    $arr2 = [4,5,6]; 

    $arr3 = array_merge($arr1, $arr2);


    $arr4 = [...$arr1];
    print_r($arr4);


    $numbers = range(1,4);

   // print_r($numbers);

   $newNumbers = array_map(function($number) {
        return "Number:  $number";

   }, $numbers);

  // print_r($newNumbers)


  $filteredNumbers = array_filter($numbers, fn($number) => $number <=10);

  print_r($filteredNumbers);


  $sum = array_reduce($numbers, fn($carry, $number) => $carry + $number);

  var_dump($sum);

  printf(" %s likes to eat %s", "Henry", "cake.");

  
?>