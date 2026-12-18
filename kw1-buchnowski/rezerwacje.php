<?php 
require_once 'funkcje.php';
require_once 'naglowek.php';



?>
<body>
    <form method="post" action="rezerwacje.php">
        <label>Imię</label>
        <input type="text" name="imie" required><br>
        <label>Usługa</label>
        <select name="usluga" required>
            <option value="diagnoza">Diagnoza</option>
            <option value="czyszczenie">Czyszczenie</option>
            <option value="wymiana">Wymiana Dysku</option>
        </select><br>
        <label>Uwagi</label>
        <textarea name="uwagi"></textarea><br>
        <input type="submit" value="Zarezerwuj">
    </form>
</body>

<?php 
require_once 'stopka.php';
?>