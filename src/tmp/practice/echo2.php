<?php 

$i = [1, 2, 3, 4, 5];
// foreach文を使って配列の要素を順番に表示する
foreach ($i as $value) {
    echo $value . PHP_EOL;
}

$j =[
    'ichi' => 'one',
    'ni' => 'two',
    'san' => 'three',
    'shi' => 'four',
];
// foreach文を使って連想配列の要素を順番に表示する
foreach ($j as $key => $value) {
    echo $key . ':' . $value . PHP_EOL;
} 

echo '------------------' . PHP_EOL;
 
$currencies = [
    'japan' => 'yen',
    'usa' => 'dollar',
    'china' => 'yuan',
    'south_korea' => 'won',
];
// foreach文を使って連想配列の要素を順番に表示する
foreach ($currencies as $key => $currency) {
    echo $key . ':' . $currency . PHP_EOL;
} 




?>