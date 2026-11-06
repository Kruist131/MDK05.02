<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Многомерные массивы</h1>
    <h2>Объявление</h2>
    <?php
    $animals = [['Кот','Собака'],['Синица','Голубь', 'Пингвин',],['Лосось','Щука']];
     ?>
<h2>Вывод на экран</h2>
<?php
foreach ($animals as $group){
foreach ($group as $animal){
   echo "<p>$animal </p>";
}


}
?>
<H2>Ассоциативные массивы</H2>
<?php
$animals = ['Животные' => ['Кот','Собака'],'Птицы'=> ['Синица','Голубь', 'Пингвин',],'Рыбы' =>['Лосось','Щука']];
foreach ($animals as $key => $group){
    echo "<h3>$key</h3>";
    foreach ($group as $animal){
        echo "<p>$animal </p>";
    }
}
?>
<h2>Обращение к элементу</h2>
<?php
echo $animals['Птицы'][1];
?>
<h2>Ещё пример</h2>
<?php

           
            $animals =['Животные' => [['name' => 'кот', 'ability' => 'мяукать'], ['name' => 'собака', 'ability' => 'гавкать']], 'Птицы' => [ ['name' => 'Голубь', 'ability' => 'летает'], ['name' =>'Синица', 'ability' => 'поет'], ['name' =>'Пингвин', 'ability' => 'красивый']], 'Рыбы' => [['name' => 'Лосось', 'ability' => 'плавает'], ['name' => 'Щука', 'ability' => 'мяукает']]];
            foreach($animals as $key => $group){
                echo "<h3>$key</h3>";
                foreach($group as $animal){;
                    echo '<p>' . $animal['name'] . '-' . $animal['ability'] . '</p>';
                    }
                }
            ?>
</body>
