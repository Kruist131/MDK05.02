<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Практическая 7</h1>
    
    <?php
    $Tovari =[
    ['name' => 'Беговая дорожка', 'category' => 'Тренажёры', 'price'=> '100000','brand'=> 'kristinsky', 'imageUrl' => '/img/beg.dorocha.jpg', 'stock'=> 'В наличии', 'offer'=> '15%'],
    ['name'=> 'степпер', 'category'=> 'тренажеры', 'price'=> '3052', 'brand' => 'fitronix','imageUrl' => '/img/orig.jpg', 'stock'=> 'В наличии', 'offer'=> '5%'],
    ['name'=> 'велотренажер', 'category'=> 'тренажеры', 'price'=> '13000', 'brand' => 'Torneo', 'imageUrl'=> '/img/orig.jpg', 'stock'=>'В наличии', 'offer'=>''],
    ['name'=> 'Силовая скамья', 'category'=> 'тренажеры', 'price'=> '10600', 'brand' => 'Unixfit','imageUrl'=>'/img/skamya.webp','stock'=>'В наличии','offer'=>'50%'],
    ['name'=> 'Эллипсоид', 'category'=> 'тренажеры', 'price'=> '28000', 'brand' => 'Evo fitness','imageUrl' => '/img/elipsoid.webp', 'stock'=> 'В наличии','offer'=>'67%'],
    ['name'=> 'Гребной тренажер', 'category'=> 'тренажеры', 'price'=> '17500', 'brand' => 'DFC Yamo', 'imgUrl'=>'/img/grebla.jpg', 'stock'=> 'В наличии','offer'=> '9%'],
    ['name'=> 'Гантели', 'category'=> 'тренажеры', 'price'=> '9200', 'brand' => 'Unixfit', 'imgUrl'=>'/img/gantely.webp', 'stock'=> 'В наличии','offer'=> '12%'],
    ['name'=> 'Силовая рама', 'category'=> 'тренажеры', 'price'=> '69389', 'brand' => 'Unixfit', 'imgUrl'=>'/img/silovaya rama.webp', 'stock'=> 'В наличии','offer'=> '10%'],
    ['name'=> 'Испандер', 'category'=> 'тренажеры', 'price'=> '200', 'brand' => 'Unixfit', 'imgUrl'=>'/img/ispander.webp', 'stock'=> 'В наличии','offer'=> '5%'],
    ['name'=> 'Испандер', 'category'=> 'тренажеры', 'price'=> '80000', 'brand' => 'HOMFIT', 'imgUrl'=>'/img/brysia.png', 'stock'=> 'В наличии','offer'=> '8%'],
    ]
    ?>
    <h2>Задание 2</h2>
    <?php
    foreach ($Tovari as $tip){
        echo "Название товара -{$tip['name']} <br> Категория - {$tip['category']} <br> Бренд - {$tip['brand']} <br> Цена - {$tip['price']} <br> <br>";

    }
    ?>

