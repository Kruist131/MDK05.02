<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Анонимные функции</h1>
 <h2>Приминение коллбека</h2>
<?php
$nums = [22, 4, 5, 77, 45, 8];
$res = array_map(function($num) {
    return $num **  2;
}, $nums);
var_dump($res);
?>
<h2>Задание</h2>
<?php
$nums = [22, 4, 5, 77, 45, 8];
$filtered_nums = array_filter ($nums,function ($num){
    return $num < 30;
},);
var_dump($filtered_nums);
?>
<h2>Анонимные функции в переменных</h2>
<?php
$func = function($a){
return $a ** 3;
};
echo $func(3);
?>
<h2>Захват лишних переменных</h2>
<?php
$k = 5;
$res = array_filter($nums, function($num) use ($k) {
    return $num % $k == 0;
} );
var_dump($res)
?>
