<?php
require_once ('Animal.php');
require_once ('Frog.php');
require_once ('Ape.php');

//Realease 0
$sheep = new Animal("shaun");

// echo "Nama Hewan : " . $sheep->name ."<br>"; // "shaun"
// echo "Jumlah Kaki : " . $sheep->legs ."<br>"; // 4
// echo "Berdarah dingin : " . $sheep->cold_blooded ."<br> <br>"; // "no"

echo "Name : " . $sheep->name ."<br>"; // "shaun"
echo "legs : " . $sheep->legs ."<br>"; // 4
echo "cold blooded : " . $sheep->cold_blooded ."<br> <br>"; // "no"

$kodok = new Frog("buduk");
$kodok->jump() ; // "hop hop"
echo "Name : " . $kodok->name ."<br>";
echo "legs : " . $kodok->legs ."<br>";
echo "cold blooded : " . $kodok->cold_blooded ."<br>";
echo "Jump : " . $kodok->jump() ."<br> <br>";

//Realease 1
$sungokong = new Ape("kera sakti");
$sungokong->yell(); // "Auooo"
echo "Name : " . $sungokong->name ."<br>";
echo "legs : " . $sungokong->legs ."<br>";
echo "cold blooded : " . $sungokong->cold_blooded ."<br>";
echo "Yell : " . $sungokong->yell() ."<br> <br>";

?>