<?php
require "dane-start.php";

$ceny = array_column($produkty, "cena");
$liczbaProduktow = count($produkty);
$sredniaCena = $liczbaProduktow > 0 ? array_sum($ceny) / $liczbaProduktow : 0;
$najwyzszaCena = $liczbaProduktow > 0 ? max($ceny) : null;
$najnizszaCena = $liczbaProduktow > 0 ? min($ceny) : null;
$kategorie = implode(", ", array_unique(array_column($produkty, "kategoria")));

usort($produkty, static fn(array $a, array $b): int => $a["cena"] <=> $b["cena"]);



echo "<h1>Katalog produktów</h1>";
echo "<p>Liczba produktów: {$liczbaProduktow}</p>";
echo "<p>Średnia cena: " . number_format($sredniaCena, 2, ",", ".") . " zł</p>";
if ($najwyzszaCena !== null && $najnizszaCena !== null) {
    echo "<p>Najwyższa cena: " . number_format($najwyzszaCena, 2, ",", ".") . " zł</p>";
    echo "<p>Najniższa cena: " . number_format($najnizszaCena, 2, ",", ".") . " zł</p>";
}
echo "<p>Kategorie: " . $kategorie . "</p>";

echo "<table border='20'>
    <tr><th>Nazwa</th>
    <th>Cena</th></tr>";

foreach ($produkty as $produkt) {
    $nazwa = $produkt["nazwa"];
    $cena = number_format($produkt["cena"], 2, ",", ".");
    echo "<tr><td>{$nazwa}</td><td>{$cena} zł</td></tr>";
}

echo "</table>";
?>
