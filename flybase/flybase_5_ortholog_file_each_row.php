<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";

	$fajl = $f3."lista_dm_result.csv";
	$fajl3 = $f3."lista_dm_result_each_row.csv";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl3."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$drosi = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(";",$sor_tartalom);

	$FBgn = trim($mezo[0]);
	$uniprot = trim($mezo[1]);

	$drosi[$FBgn] = $uniprot;
}

$eredmeny = [];
foreach ($drosi as $FBgn => $unip) {

	$ups = explode(",", $unip);
	$this_row = "";
	foreach ($ups as $key => $up) $this_row .= $FBgn . ";" . $up . "\n";

	$eredmeny[] = $this_row;
	fwrite($fajl_beolvas3, $this_row);

}

/* RESULT  */

print "<textarea>\n";

foreach ($eredmeny as $key => $value) print $value;

print "</textarea>\n<BR>";
print count($eredmeny) . count($drosi);
?>