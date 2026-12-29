<?php
// Datas

echo date('d');
echo "<hr>";

echo date('D');
echo "<hr>";

echo date('m');
echo "<hr>";

echo date('M');
echo "<hr>";

echo date('y');
echo "<hr>";

echo date('Y');
echo "<hr>";

echo date('l');
echo "<hr>";

echo date('d/m/Y h');
echo "<hr>";

echo date('d/m/Y H');
echo "<hr>";

echo date('d/m/Y H:i:s');
echo "<hr>";

date_default_timezone_get('America/sao_paulo');
echo date('d/m/Y H:i:s');
echo "<hr>";

$date = date('y-m-d'); // DATE
echo $date;
echo "<hr>";

$datetime =  date('y/m/d H:i:s'); // datetime

echo $datetime;
echo "<hr>";

// TIME

$time = time();
echo date('d/m/Y');
echo "<hr>";

//MKTIME

$data_pagamento = mktime(15,30,02,15,2023);
echo date('d/m - h:i', $data_pagamento);


echo "<hr>";

// STRTOTIME

$data = '2019-04-10 13:30:00';
$data = strtotime($data);

echo date('d/m/Y', $data);










echo "<hr>";