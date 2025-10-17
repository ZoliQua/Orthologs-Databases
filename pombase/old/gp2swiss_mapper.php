<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$fajl = "gp2swiss_source.txt";
	$fajl2 = "gp2swiss_mapper_source.txt";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\t";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl2."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$sor = 0;
$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode("\t",$sor_tartalom);

		$a = str_replace("PomBase:", "", trim($mezo[0]));
		$b = str_replace("UniProtKB:", "", trim($mezo[1]));

		if(!array_key_exists($a, $pombe)) $pombe[$a] = array($b);
		else $pombe[$a][] = $b;

}

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$pombe_ids = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);

		$pombe_id = trim($mezo[0]);
		$tobbi = trim($mezo[1]);

		$pombe_ids[$pombe_id] = $tobbi;

}

// EREDM
$eredmeny = array();

/* RESULT  */
$sor = 0;
$sor2 = 0;
print "<textarea>\n";

foreach ($pombe as $elem1 => $arr) {

		$sor++;

		foreach ($arr as $num2 => $elem2){

			if(!array_key_exists($elem1, $pombe_ids)) continue;

			$sor2++;
			print $elem1.";".$elem2.";". $pombe_ids[$elem1] ."\n";
		}  
		//print ";". count($pombe[(trim($orf))]);
}

print "</textarea>\n<BR>";
print $sor . " - ". $sor2;
print "! GAME OVER !";
?>