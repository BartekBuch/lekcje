<?php
// a) var_dump pokazuje typ i wartość (echo pokazuje tylko wartość)
$nazwa = "Mysz Razer"; $cena = 199.00; $ilosc = 15; $promocja = false;
echo "<pre>"; var_dump($nazwa, $cena, $ilosc, $promocja); echo "</pre>";

// b) napisy łączy KROPKA, nie plus
$opis = "Procesor";
$opis .= " Ryzen 5";
echo "Produkt: $opis<br>"; // cudzysłów podwójny podstawia zmienną
echo 'Produkt: $opis<br>'; // pojedynczy - wypisuje dosłownie

// c) == porównuje po zamianie typów, === wymaga też tego samego typu
var_dump(5 == "5"); // true
var_dump(5 === "5"); // false

// d) dane z formularza są napisem; przecinek to nie separator dziesiętny
var_dump((float) "12.50"); // 12.50
var_dump((float) "12,50"); // false
var_dump(is_numeric("12,50")); // false
echo number_format(1234.5, 2, ',', ' ') . " zł"; // kwota po polsku
?>