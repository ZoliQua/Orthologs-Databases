<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$fajl = "lek_ee.txt";
	$eredm = "lek_ee_result.csv";
	
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\t";
	
	$fajl_beolvas0 = fopen($eredm,"r");
	if(!$fajl_beolvas0) $hiba .= "Nem tudtam beolvasni a <b>". $eredm ."</b> fájlt (lekérő) hozzáadásra!";
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$sor = 0;
$ortho = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	elseif (substr($sor_tartalom, 0, 1) == "#" AND substr($sor_tartalom, 1, 3) == "Iso") $sor++;
	elseif (substr($sor_tartalom, 0, 2) == "sc" OR substr($sor_tartalom, 0, 2) == "hs") {
	
		$mezo = explode("\t",$sor_tartalom);
		
		if(!array_key_exists($sor, $ortho)) $ortho[$sor] = array();
		if(!array_key_exists("sc", $ortho[$sor])) $ortho[$sor]["sc"] = array();
		if(!array_key_exists("hs", $ortho[$sor])) $ortho[$sor]["hs"] = array();

		if ( empty($mezo[3]) ) continue;
		
		if(strpos($mezo[3], "|")) {
			$mezoz = explode("|",$mezo[3]);
			$ortho[$sor][substr($sor_tartalom, 0, 2)] = array();
			foreach ($mezoz as $i => $k) $ortho[$sor][substr($sor_tartalom, 0, 2)][] = $k;
		}
		else $ortho[$sor][substr($sor_tartalom, 0, 2)][] = $mezo[3];
	
		}	
}


// EREDM

$eredmeny = array();


foreach ($ortho as $sor_id => $arr){

	foreach ($arr as $id => $schc){

		if($id == "sc") {

			foreach ($schc as $key1 => $value1) {

				foreach ($arr["hs"] as $key => $value) $eredmeny[] = $value1 . ";" . $value;

			}

		}

	}

}

/* RESULT  */

print "<textarea>\n";


foreach($eredmeny as $sid => $parray){
	
	print $parray. "\n";


}

print "</textarea>\n<BR>";
print "! GAME OVER !";
?>