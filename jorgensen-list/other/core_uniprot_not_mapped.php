<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$lekeres = "not_mapped.txt";
	
	$hiba = "";
	$szetszed = "\n";
	
	$fajl_beolvas0 = fopen($lekeres,"r");
	if(!$fajl_beolvas0) $hiba .= "Nem tudtam beolvasni a <b>". $lekeres ."</b> fájlt (lekérő) hozzáadásra!";
	
	if($hiba != "") die($hiba);

/* 0. kör Keresési lista betöltése a $lekeres fájlból, típusa: csv;

	ennek felépítése a következő:	
	Protein Name, UniProt KB, RefSeq 1, Entrez Gene iD */
	
	$fajl_tartalom = fread($fajl_beolvas0, filesize($lekeres));
	$ujsor = explode($szetszed,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);
	
	$sor = 0;
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
	
		$sor++;
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);

			print "<a href=\"http://www.uniprot.org/uniprot/?query=".$mezo[0]."&sort=score\" target=\"_blank\">".$mezo[0]."</a><BR>";
		
			}	
	}

print "! GAME OVER !";

?>