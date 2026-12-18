<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Функции для массивов</h1>
    <h2>Слияние массивов - array_merge()</h2>
    <?php
    $nums = [2,42,7,33];
    $nums2 = [4,8,13,44];
    $res = array_merge($nums, $nums2);
    var_dump($res);
    ?>
</body>
</html>