<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$fajl = "gp2swiss_orth_result.csv";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$ents_orf = array();
$ents_name = array();
$ents_unip = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(";",$sor_tartalom);

	if ( trim($mezo[5]) == "NONE" ) continue; 
		
	$orf = trim($mezo[2]);
	$name = trim($mezo[3]);
	$mezoU = explode(",", trim($mezo[4]));
	$mezoE = explode(",", trim($mezo[5]));

	foreach ($mezoE as $n => $l) {

		$e = trim($l);
		
		if( ! array_key_exists($e, $ents_orf) ) $ents_orf[$e] = $orf;
		if( ! array_key_exists($e, $ents_name) ) $ents_name[$e] = $name;
		
		foreach ($mezoU as $k => $unip) {
			if( ! array_key_exists($unip, $ents_unip) ) $ents_unip[$e] = array($unip);
			elseif( ! in_array($unip, $ents_unip[$e]) ) $ents_unip[$e][] = $unip;
		}

	}

	$sor++;
}
print $sor;
// EREDM

$eredmeny = array();

foreach ($ents_name as $ent => $name) {

	$return = $ent . ";" . $name . ";" . $ents_orf[$ent] . ";";

	$ret = "";
	foreach ($ents_unip[$ent] as $k => $v) $ret .= $v.", ";

	$return .= substr($ret, 0, -2);
	$eredmeny[] = $return . "\n";

}

/* RESULT  */

print "<textarea>\n";

foreach ($eredmeny as $k => $v) print $v;

print "</textarea>\n<BR>";
print count($eredmeny);
print "! GAME OVER !";
?>