<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Практическая №4 </h1>
    <h2>Зажание №1</h2>
    <?php
    function circleLenght($r){
        return 2 * 3 * $r;

    }
    echo  'Радиус окружности = '. circleLenght  (9)   .   '   (  Число пи округлено до 3)';
    ?>
    <h2>Задание №2</h2>
    <?php
    function ploshadTriangle($a, $b, $c){
    if ($a + $b > $c && $a + $c > $b && $b + $c > $a) {
        $p = ($a + $b + $c) / 2; 
        $ploshad = sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));
        return round($ploshad);
    } else {
        return "Треугольник с такими сторонами не существует";
    }
}

echo 'Площадь треугольника равна = ' . ploshadTriangle(10, 5, 7)   . '  (число округлено до целого)';
        ?>
        <h2>Задание №3</h2>
        <?php
     function maxDelitel($a){
    //Наибольший делитель (кроме самого числа) — начинаем с половины числа
    for ($i = intdiv($a, 2); $i >= 1; $i--) {
        if ($a % $i == 0) {
            return $i;
        }
    }
    
}

echo maxDelitel(6) . " = наибольший делитель для числа";
?>
<h2>Задание №4</h2>
<?php
 function allDeliteli($a){
            $deliteli = [];
            for ($i = 1; $i <= $a; $i++) {
                if ($a % $i == 0) {
                    $deliteli[] = $i;
                }
            }
            return $deliteli;
        }

        foreach (allDeliteli(12) as $d) {
            echo $d . ' ';
        }
        ?>
