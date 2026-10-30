<?php

const VAT = 0.23; //stała: wartość ktorej program nie zmiania

$netto = 800;
$brutto = $netto * (1*VAT); //nawiasy jak w matmie
$raty = $brutto / 10;
$calych = intdiv(1000, 300); //dzielenie calkowite
$reszta = 1000 % 300; //reszta z dzielenia
$potega = 2 ** 10;

$ilosc = 5;
$ilosc +=3;
$ilosc++;

$opis = "Procesor";
$opis .=" Ryzen 5";

echo "Produkt: $opis<br>"; //cudzyslow podwojny podstawa zmienne
echo 'Produkt: $opis<br>'; //pojedynczy - wypisuje doslownie
?>