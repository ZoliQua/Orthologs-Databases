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

	$fajl = $f1."lista_dm.csv";
	$fajl2 = $f2."FBgn_to_uniprot_OUTPUT.csv";
	$fajl3 = $f3."lista_dm_result.csv";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl2."</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl3."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$drosi = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(";",$sor_tartalom);

	if(!array_key_exists(trim($mezo[0]), $drosi)) $drosi[trim($mezo[0])] = array(trim($mezo[1]));
	else $drosi[trim($mezo[0])][] = trim($mezo[1]);
}

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed2,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed1,$fajl_tartalom);

$szerki = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;

	$mezo = explode(";",$sor_tartalom);

	if(!array_key_exists(trim($mezo[0]), $szerki)) $szerki[trim($mezo[0])] = $mezo;

}


// EREDM
$eredmeny = array();
$lekeresi = "";

foreach ($szerki as $k => $v) {

	if(array_key_exists($k, $drosi)) {

		$popsi = "";
		foreach ($drosi[$k] as $l => $p) $popsi .= $p.",";

		$eredmeny[] = $k . ";" . substr($popsi, 0, -1) . ";" . $v[1] . ";" . $v[2] . ";" . $v[3] . ";" . $v[4] . ";" . $v[5]; 
		$lekeresi .= $k . ";" . substr($popsi, 0, -1) . ";" . $v[1] . ";" . $v[2] . ";" . $v[3] . ";" . $v[4] . ";" . $v[5] . "\n";

		if( strlen($lekeresi) > 1000){
	 		fwrite($fajl_beolvas3, $lekeresi);
	 		$lekeresi = "";
 		}

	}

}

fwrite($fajl_beolvas3, $lekeresi);

/* RESULT  */

print "<textarea>\n";

foreach ($eredmeny as $key => $value) print $value . "\n";

print "</textarea>\n<BR>";
print count($eredmeny) . count($drosi) . " ". count($szerki);
?>