<?php

// var_dump pokazuje typ i wartosc 
// echo tylko wartosc 
$nazwa = "mysz Razer"; // string - napis
$cena = 199.00;        // float - liczba z czescia ulamkowa
$ilosc = 15;           // int - liczba calkowita
$promocja = false;      // bool - prawda/falsz
$opis = null;           // null - brak wartosci

echo "<pre>";
var_dump($nazwa, $cena, $ilosc, $promocja, $opis);
echo "</pre>";

?>