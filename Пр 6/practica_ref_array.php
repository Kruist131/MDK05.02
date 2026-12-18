<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<h1>Практическая 6 (2)</h1>
<h2>Задание 1</h2>
<?php
$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
$odds = array_filter( $array, function ($value) { return !($value & 1); 
} ); 
print_r($odds); 
 ?> 
 <h2>Задание 2</h2>
<?php

$array = [1, 2, 3, 4, 5, 6, 7];
$array = array_map( function ($val) { 
    return ($val * $val); 
}, 
    $array ); 
    print_r($array); 
    
    ?>