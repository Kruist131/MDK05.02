<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h2>Задание 1</h2>
<?php
$numbers = [1,3,13,5,7,15,41];
//фильтруем массив оставляя только нечётные числа
//array_filter создаёт новый массив оставляя в нем только то что удовлетворяет условие работает с 3 параметрами array,collback,mode
$even = array_filter($numbers,function($num){
 $num % 2 ==0);   
}  


 
//сообщает оставить или удалить
if ($even) {
    print_r($even);
} else {
    echo "Чётных  чисел нет";
}
?>
<h2>Задание 2</h2>
<?php
$numbers = [-1,-2,0,1,2,3];
//применяем функцию возведения в куб к каждлму
//array_map- берет массив прогоняет его каждый элемент через функцию и возвращает новый массив с изм. значениями
$cubes = array_map (fn($n) =>  $n ** 3,$numbers);
//сообщает каким стало изм. значение 
var_dump($cubes);
?>
<h2>Задание 3</h2>
<?php 
$numbers = [2,4,6,8,10];
$sum =  array_reduce($numbers, fn($carry,$n) => $carry + $n, 0);
$product = array_reduce ($numbers, fn($carry,$n) => $carry *$n, 1);
$count =  count($numbers);
$arihmetic = $sum/$count;
$geometric = $product ** (1/$count);

echo "Среднее арифметическое:
$arihmetic <br>";
echo "Среднее геометрическое:
$geometric";
?>


