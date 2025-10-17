<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$fajl = "sp_pombe_to_unip.csv";
	$fajl2 = "pombase_sp_to_sc_query_deg2.csv";
	$fajl3 = "sp_unip_to_entrez.csv";
	$fajl4 = "sp_pombe_to_names.csv";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl2."</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"r");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl3."</b> fájlt hozzáadásra!";
	
	$fajl_beolvas4 = fopen($fajl4,"r");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl4."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(";",$sor_tartalom);

	if(!array_key_exists(trim($mezo[0]), $pombe)) $pombe[trim($mezo[0])] = array(trim($mezo[1]));
	else $pombe[trim($mezo[0])][] = trim($mezo[1]);
}

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed2,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed1,$fajl_tartalom);

$orths = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;

	$mezo = explode(";",$sor_tartalom);

	if ( trim($mezo[1]) == "NONE") continue;

	$mezok = explode(",",trim($mezo[1]));

	foreach ($mezok as $k => $v) {
		
		if(!array_key_exists($v, $orths)) $orths[$v] = array(trim($mezo[0]));
		else  $orths[$v][] = trim($mezo[0]);

	}
}

$fajl_tartalom = fread($fajl_beolvas3, filesize($fajl3));
$ujsor = explode($szetszed2,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed1,$fajl_tartalom);

$ents = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	$mezo = explode(";",$sor_tartalom);
		
	if(!array_key_exists(trim($mezo[0]), $ents)) $ents[trim($mezo[0])] = array(trim($mezo[1]));
	else  $ents[trim($mezo[0])][] = trim($mezo[1]);

}

$fajl_tartalom = fread($fajl_beolvas4, filesize($fajl4));
$ujsor = explode($szetszed2,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed1,$fajl_tartalom);

$names = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	$mezo = explode(";",$sor_tartalom);

	if(!array_key_exists(trim($mezo[0]), $names) ) $names[trim($mezo[0])] = trim($mezo[1]);
}


// EREDM
$eredmeny = array();
$unips = array();

foreach ($orths as $ort=> $ort_arr) {

	foreach ($ort_arr as $k => $sgd){

		$return = $sgd . ";";
		//$return .= count($ort_arr) . ";";
		$return .= $ort . ";";

		if(array_key_exists($ort, $names)) $return .= $names[$ort] . ";";
		else $return .= "n/a;";

		$h = "";
		$z = "";

		if(array_key_exists($ort, $pombe)){

			foreach ($pombe[$ort] as $k => $v) {
				$h .= $v . ",";
				if(!in_array($v, $unips)) $unips[] = $v;

				if(array_key_exists($v, $ents)){

					if($z != "") $z = str_replace("NONE ", "", $z);
					foreach ($ents[$v] as $k2 => $v2) {
						$pos = strpos($z, $v2);
						if ($pos === false) {

							$z .= $v2 . ",";
						}
					}
				}
				else $z .= "NONE ";
			}
			$h = substr($h, 0, -1);
			$z = substr($z, 0, -1);

		}
		else $h = "NONE";

		if($h == "NONE") $z = "NONE";

		$return .= $h . ";";
		$return .= $z . ";\n";
		$eredmeny[] = $return;
	}

}




/* RESULT  */
$sor = 0;
print "<textarea>\n";

foreach ($unips as $key => $value) print $value."\n";

print "</textarea>\n<BR>";

print "<textarea>\n";

foreach ($eredmeny as $key => $value) print $value;

print "</textarea>\n<BR>";
print count($eredmeny) . "-".count($pombe)."-".count($orths);
print "! GAME OVER !";
?>