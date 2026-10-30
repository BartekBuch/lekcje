


<?php

const VAT = 0.23;
$nazwaproduktu = "mysz Razer"; // string - napis
$netto = "899,00";
var_dump ($netto);
$netto = str_replace(',','.',$netto);
if (is_numeric($netto))
{
$ilosc = (int) "3 sztuki";
$netto = (float) $netto;
$brutto = $netto +  $netto*(1+VAT);
$bruttocal = $brutto * $ilosc;
$raty = $brutto / 10;
$rabat=0.10;
$bruttocalporabat = $bruttocal - ($rabat * $bruttocal);
} else
{
 echo "Zla wartosc netto";
return 0;

}
//var_dump ($cena, $szt, $zle);
//var_dump (is_numeric("12,50"), is_numeric("12,50"), is_numeric("abc"));


$form = file_get_contents("cennik.html");
$form = str_replace("%%nazwa%%", $nazwaproduktu, $form);
$form = str_replace("%%netto%%", number_format($netto, 2,",","." ). " zł", $form);
$form = str_replace("%%brutto%%", number_format($brutto, 2,",","." ). " zł", $form);
$form = str_replace("%%ilość%%", $ilosc, $form);
$form = str_replace("%%wartosc%%", number_format($bruttocal, 2,",","." ). " zł", $form);

var_dump ($netto, $brutto, $ilosc);


echo $form . "<br>";
echo round($raty, 2) . "<br>";
echo $rabat*100 . "%<br>";

echo $bruttocalporabat . "<br>";
?>