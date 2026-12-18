      <h1>Функции для массивов</h1>
        <h2>Задание 1</h2>
        <?php
        $array = [5, -4, 3, 2, 1, 0, -1, -2, 3, -4, -5]; //создаёт массив
        echo 'Начальный массив: ';
        print_r($array);
        echo "<br><br>";
        function posNum($val)// возвращает true если число больше -1, и False если отриц.
        {
            return $val >= 0;
        }
        $numbers = array_filter($array, "posNum");//перебирает массив и оставляет те элементы,для которых функция posNum вернула True.
        echo 'Результат: ';
        echo (implode(', ', $numbers));// объединяет оставшиеся числа в строку через запятую.
        ?>

        

        <h2>Задание 2</h2>
        <?php
        $array = [1, 2, 3, 4, 5, -1, -2, -3, -4, -5];// исход. массив
        echo "Начальный массив: ";
        print_r($array);// перемножает все элементы массива.
        echo "<br><br>Результат: ";
        $res = array_product($array);
        echo $res;
        ?>
        <hr>

        <h2>Задание 3</h2>
        <?php
        $array = [1, 2, 3, 4, 5, 0, -1, -2, -3, -4, -5];

        $min = 0;
        $max = 0;
        echo "Начальный массив: ";
        print_r($array);
        echo "<br><br>";

        foreach ($array as $index => $num) { 
            if ($num < $array[$min]) {
                $min = $index;
            }
            if ($num > $array[$max]) {
                $max = $index;
            }
        }

        $temp = $array[$min];
        $array[$min] = $array[$max];
        $array[$max] = $temp;

        
        print_r($array);
        ?>
        <hr>
        <h2>Задание 4</h2>
        <?php
        $array = [1, 0, 3, 0, 5, 0];
        $zeros = [];

        $zeros = array_keys(
            array_filter(  //Фильтрует элементы массива через callback-функцию (Callback-функция Callback-функция. Callback-функция. Функция удалит пустые элементы входного массива array, если callback-функцию не передали.
             $array,
                function ($value) { //Функция проверяет если значение равно 0  то вернуть True, иначе False
                    return $value == 0;
                }
            )
        );

        print_r($array);
        echo "<br>";
        print_r($zeros);

        ?>
        <hr>

        <h2>Задание 5</h2>
        <?php
        $array = [1, 0, 3, 0, 5, 0];

        $array1 = array_filter(
            $array,
            function ($value) {
                return $value != 0;
            }
        );

        print_r($array1);
        ?>