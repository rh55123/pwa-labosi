<?php 
$ime="Renee";
$prezime="Horvat";
$godina="2006";

$prvoSlovo=substr($ime, 0, 1);
$DvijeZnmGodina=substr($godina, -2);

$korisnickoIme= strtolower($prvoSlovo . $prezime . "@" . $DvijeZnmGodina);

echo "<p>Korisničko ime: $korisnickoIme</p>";
?>