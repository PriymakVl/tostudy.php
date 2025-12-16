<?php
// Визначаємо спільне число проектів в базі даних
$sql00 = "SELECT COUNT(`col_id`) FROM `tbl_schools` WHERE ". $where;
$query00 = mysqli_query($link, $sql00);
$temp = mysqli_fetch_row($query00);

$posts = $temp[0];
// Находимо спільне число сторінок
$total = (($posts - 1) / $config['products_num']) + 1;
$total = intval($total);
// Якщо значення $page менше одиниці або пусте
// Переходимо на першу сторінку
// А якщо занадто велике, то переходимо на останню
if(empty($page) or $page < 0) $page = 1;
  if($page > $total) $page = $total;
// Визначаємо починаючи з якого номеру
// потрібно виводити проекти
$start = $page * $config['products_num'] - $config['products_num'];
if ($start < 0)
    $start = 0;