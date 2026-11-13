<?php

require "dane-start.php";

$wiersze = "";
$magazynwartosc = 0;
$niedostepnosc = 0;
$najdrozszy = null;
$najtanszy = null;


$szukaj = $_POST["szukaj"] ?? "";
echo "Wyniki wyszukiwania dla: " . $szukaj . "<br>";
$znaleziono = false;



foreach ($produkty as $produkt) {
    if (
        $szukaj !== "" &&
        stripos($produkt["nazwa"], $szukaj) === false
        ) {
            continue;
        }
        $znaleziono = true;

    $ilosc = $produkt["ilość"];

    $magazynwartosc += $produkt["cena"] * $produkt["ilość"];

    $status = match (true) {
        $ilosc === 0 => "brak",
        $ilosc < 5 => "ostatnie sztuki",
        default => "dostępny",
    };

    $ikona = match ($produkt["kategoria"]) {
    "Podzespoły" => "",
    "Peryferia" => "",
    "Akcesoria" => "",
    default => ""
};
    
    if ($ilosc === 0) {
        $niedostepnosc++;
    }
     if ($najdrozszy === null || $produkt["cena"] > $najdrozszy["cena"]) {
        $najdrozszy = $produkt;
    }
    
    if ($najtanszy === null || $produkt["cena"] < $najtanszy["cena"] && $produkt["ilość"] > 0) {
        $najtanszy = $produkt;
    }


    $wiersze .= "
    <tr>
        <td>{$produkt['nazwa']}</td>
        <td>{$produkt['kategoria']}</td>
        <td>" . number_format($produkt['cena'], 2, ",", ".") . " zł</td>
        <td>{$produkt['ilość']}</td>
        <td>{$status}</td>
    </tr>";
}

if (!$znaleziono) {
    $wiersze = '
    <tr>
        <td colspan="6">
            Nie znaleziono produktu
        </td>
    </tr>';
}

$form = file_get_contents("magazyn.html");
$form = str_replace("%%wiersze%%", $wiersze, $form);

echo $form;

echo "Łączna wartość magazynu: " . number_format($magazynwartosc,2,",",".") . " zł" . "<br>";
echo "Liczba produktów niedostępnych: " . $niedostepnosc . "<br>";

if ($najdrozszy !== null){
echo "Najdroższy produkt: " . $najdrozszy["nazwa"] . " " . number_format($najdrozszy["cena"],2,",",".") . " zł" . "<br>";
}

if ($najtanszy !== null){
echo "Najtanszy produkt: " . $najtanszy["nazwa"] . " " . number_format($najtanszy["cena"],2,",",".") . " zł" . "<br>";
}

?>


