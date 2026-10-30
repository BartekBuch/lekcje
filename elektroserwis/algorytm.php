<?php
require "dane-start.php";

$suma = 0;          // suma wartosci magazynu
$brakuje = 0;       // zliczanie produktow z iloscia 0
$najdrozszy = null; // maksimum: na start "jeszcze nic"

foreach ($produkty as $p) {
    $suma += $p["cena"] * $p["ilosc"];

    if ($p["ilosc"] == 0) {
        $brakuje++;
    }

    // pierwszy produkt albo drozszy od dotychczasowego
    if ($najdrozszy === null || $p["cena"] > $najdrozszy["cena"]) {
        $najdrozszy = $p;
    }
}

// wyszukiwanie liniowe: przerywamy, gdy znajdziemy
$szukane = "Kabel HDMI 2m";
$znaleziony = null;

foreach ($produkty as $p) {
    if ($p["nazwa"] === $szukane) {
        $znaleziony = $p;
        break; // dalej nie ma po co szukac
    }
}

echo "Wartosc magazynu: " . number_format($suma, 2, ',', ' ') . " zl<br>";
echo "Niedostepne: $brakuje<br>";
echo "Najdrozszy: " . $najdrozszy["nazwa"] . "<br>";
echo $znaleziony === null
    ? "Nie znaleziono"
    : "Znaleziono: " . $znaleziony["nazwa"];

?>