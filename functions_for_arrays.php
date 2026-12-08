<h1>Фнонимные функции</h1>
<p>Применение коллбекка</p>
<?php 
$nums = [22, 4, 5, 77,45, 8];
$res =  array_map(function($num){
    return $num ** 2;
}, $nums);
?>
<?php
?>
<h1>Задание 1 - вывести все числа до нуля</h1>
<?php 
$numbers = [4.5, -2.1, 8.0, 3.14, 0, 7.2, 9.9];
// 1. Находим индекс (позицию) нуля в массиве. array_search($что_ищем, $где_ищем, $строгое_сравнение)
$zeroIndex = array_search(0, $numbers);
// 2. Вырезаем часть массива с начала (индекс 0) до нуля включительно
if ($zeroIndex !== false) {
    //array_slice($массив, $отступ, $длина, $сохранять_ключи)
    $result = array_slice($numbers, 0, $zeroIndex + 1);
    echo implode(', ', $result); // Выведет: 4.5, -2.1, 8, 3.14, 0
}
?>
<h1>Задание 2 - найти произведение его элементов</h1>
<?php 
$numbers = [2.5, 4, -1.5, 2];
// Вычисляем произведение всех элементов массива. array_product($array)
$product = array_product($numbers);
echo "Произведение элементов: " . $product;
?>
<h1>Задание 3 - поменять местами наибольший и наименьший</h1>
<?php 
$numbers = [15, 4, 89, -3, 42, 10];
// 1. Находим само максимальное и минимальное значения
$maxVal = max($numbers);
$minVal = min($numbers); 
// 2. Находим индексы, на которых они стоят в массиве
$maxIndex = array_search($maxVal, $numbers); 
$minIndex = array_search($minVal, $numbers); 
// 3. Меняем элементы местами по их индексам
$numbers[$maxIndex] = $minVal;
$numbers[$minIndex] = $maxVal;
echo implode(', ', $numbers);
?>
<h1>Задание 4 -  массив их номеров нулевых элементов</h1>
