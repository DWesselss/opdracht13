<?php

// Variabele
$aantal = 10;

// Check of het een getal is
if (is_numeric($aantal)) {
    echo "Correct ingevoerd.";
} else {
    echo "Voer een geldig getal in.";
}

echo "<br>";

// Test met ongeldig voorbeeld
$aantal = "tien";

if (is_numeric($aantal)) {
    echo "Correct ingevoerd.";
} else {
    echo "Voer een geldig getal in.";
}

?>