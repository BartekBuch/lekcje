<?php
// naglowek.php - początek każdej strony
// $tytul ustawia strona, która dołącza ten plik (PRZED require)
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($tytul ?? "ElektroSerwis"); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="container my-3">
    <a href="rezerwacje.php">Rezerwacja</a> |
    <a href="wizyty.php">Moje Wizyty</a> |
    <a href="rezerwacje.php">Wyczyść</a>
</nav>
<main class="container">