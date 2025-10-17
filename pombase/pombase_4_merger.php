<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE 3 Ortholog Human FILE */
/* Includer File */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */
	
	$fajl[1] = $f3 . "db_pombase_sp_to_hs.csv"; // OUTPUT write! /1
	$fajl[2] = $f3 . "db_pombase_sc_to_hs.csv"; // OUTPUT write! /2
	$fajl[3] = $f3 . "db_pombase_sp_to_sc.csv"; // OUTPUT write! /2

	$file = $f3 . "db_pombase_merged.csv";

	$fajl_beolvas = FajlBeolvas($file, "w+");

/* BEOLVAS */

 foreach ($fajl as $key => $this_file) {
 	
 	$kiir = file_get_contents($this_file);
 	fwrite($fajl_beolvas, $kiir);
 }

print "Merge was successful!";

print $time->End();
?>