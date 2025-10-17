<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$fajl = "pombase_sp_to_hs_clear.csv"; //tényleges fordítás mik léteznek a PombeCerevben PombaHuman kapcsolatok
	$fajl2 = "sp_list_sp_to_sc_deg2.txt"; //lista a PombeCerev által lefordított BuddingFission fehérjékről, mivel budding >> fission >> human fordítunk
	$fajl3 = "biogrid_nevek.txt";
	$fajl4 = "hs_entrez_to_uniprot.csv";
	

	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas1 = fopen($fajl,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl."</b> fájlt hozzáadásra!";
	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl2."</b> fájlt hozzáadásra!";
	$fajl_beolvas3 = fopen($fajl3,"r");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl3."</b> fájlt hozzáadásra!";
	$fajl_beolvas4= fopen($fajl4,"r");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl4."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$sor = 0;
$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);		
		if(!array_key_exists(trim($mezo[0]), $pombe)) $pombe[trim($mezo[0])] = array(trim($mezo[1]));
		else $pombe[trim($mezo[0])][] = trim($mezo[1]);

}

/* beolvasása 2 */

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$ORFs = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {		
	if ( empty($sor_tartalom) ) continue;
	$ORFs[] = trim($sor_tartalom);
}

/* beolvasása 3 */

$fajl_tartalom = fread($fajl_beolvas3, filesize($fajl3));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$names = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {		
	if ( empty($sor_tartalom) ) continue;
	$mezo = explode("\t",$sor_tartalom);
	$names[trim($mezo[1])] = trim($mezo[0]);
}


/* beolvasása 4 */

$fajl_tartalom = fread($fajl_beolvas4, filesize($fajl4));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$unips = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {		
	if ( empty($sor_tartalom) ) continue;
	$mezo = explode(";",$sor_tartalom);

	if(!array_key_exists(trim($mezo[0]), $unips)) $unips[trim($mezo[0])] = array(trim($mezo[1]));
	else  $unips[trim($mezo[0])][] = trim($mezo[1]);
}


// EREDM

$eredmeny = array();



/* RESULT  */

$sor = 0;
$cs = array();

print "<textarea>\n";

foreach ($ORFs as $num => $orf) {
	
	if (array_key_exists(trim($orf), $pombe)) {		

		foreach ($pombe[(trim($orf))] as $num2 => $cerev){

			if(array_key_exists($cerev, $names)) $cs[] = $names[$cerev];

			print $orf.";";
			print $cerev . ";";
			if(array_key_exists($cerev, $names)) {

				print $names[$cerev].";";

				$k = "";

				if(array_key_exists($names[$cerev], $unips)) {

					$k = "";
					foreach ($unips[$names[$cerev]] as $key => $value) $k .= $value . ",";
					$k = substr($k, 0, -1);

				}
				else $k = "NONE";

				print $k . ";";

			}

			else print "NONE;NONE;";
			print count($pombe[(trim($orf))])."\n";
			if(!in_array($cerev, $eredmeny)) $eredmeny[] = $cerev;
			$sor++;

		}  
	}

	else print $orf.";"."NONE;NONE;NONE;0"."\n";
}

print "</textarea>\n<BR>";

print "<textarea>\n";
foreach ($cs as $key => $value) {
	print $value . "\n";
}
print "</textarea>\n";
print $sor . " - ". count($eredmeny);
print "! GAME OVER !";
?>