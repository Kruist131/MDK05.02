<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Функции</h1>
    <h2>Определение функциии</h2>
    <?php
 
            function sayHello()
            {
                echo "Привет дуры!";
            }
            sayHello();
            sayHello();
            
        ?> 
        <h2>Передача в функциб параметров</h2>
        <?php 
        sayHello();
        function sayHello1($name){
            echo "<p>Hello, $name</p>";
        }
        sayHello1('Маша');
        ?>
        <h2>Передача в функицю параметров</h2>
        <?php 
        function PrintFullName($fName, $lName){
            echo "$fName, $lName";
        }
        PrintFullName('Марика', 'Аня');
        ?>
        <h2>Функции с параметрами по умолчанию</h2>
        <?php 
        function PrintUserInfo($fName, $lName, $role){
            echo "<p>$fName $1Name, $role</p>";


        }
        PrintUserInfo ("hello","");
        ?>
        <h2>Возвращаемое значение</h2>

    </body>
</html>