<?php

/* (c) Dúl Zoltán 2013 */
/* BIOGRID ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$db_taxid = 4896;
	$lekeres = "SP_biogrid_list.txt";
	$fajl1 = "biogrid.txt";
	
	$hiba = "";
	$szetszed = "\n";
	
	$fajl_beolvas0 = fopen($lekeres,"r");
	if(!$fajl_beolvas0) $hiba .= "Nem tudtam beolvasni a <b>". $lekeres ."</b> fájlt (lekérő) hozzáadásra!";
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl1."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

/* 0. kör Keresési lista betöltése a $lekeres fájlból, típusa: csv;

	ennek felépítése a következő:
	Protein Name, Entrez Gene iD */
	
	$fajl_tartalom = fread($fajl_beolvas0, filesize($lekeres));
	$ujsor = explode($szetszed,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);
	
	$sor = 0;
	$lekeres_lista_geneid = array();
	$lekeres_lista_geneid_num = array();
	$lekeres_lista_geneid_naam = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
	
		$sor++;
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);
			$lekeres_lista_geneid[trim($mezo[0])] = trim($mezo[1]);
			$lekeres_lista_geneid_num[trim($mezo[1])] = 0;
			$lekeres_lista_geneid_naam[trim($mezo[1])] = trim($mezo[0]);
		
			}	
	}
	
/* 1. kör BIOGRID adatbázis építése - Entrez Gene iD alapján (UniProt KB oldaláros másolva) */	
	
	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);
	
	$sor = 0;
	$sor1 = 0;
	$db_biogrid = array();	
	$db_biogrid_names = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		$sor++;	
			
		if (empty($sor_tartalom) OR $sor == 1) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);
						
			if(trim($mezo[5]) != $db_taxid OR trim($mezo[6]) != $db_taxid) continue;
			if(trim($mezo[4]) != "physical") continue;
			//if(trim($mezo[7]) != "Low Throughput") continue;
			
			
			// belehelyezzük a kapcsolatokat egy tömbbe, uniqosítva
			
			$feh1 = trim($mezo[0]);
			$feh2 = trim($mezo[1]);
			
			if(array_key_exists($feh1, $db_biogrid)) {
				if(!in_array($feh2, $db_biogrid[$feh1])) $db_biogrid[$feh1][] = $feh2;
			}
			else $db_biogrid[$feh1] = array($feh2);
			
			if(array_key_exists($feh2, $db_biogrid)) {
				if(!in_array($feh1, $db_biogrid[$feh2])) $db_biogrid[$feh2][] = $feh1;
			}
			else $db_biogrid[$feh2] = array($feh1);
			
			// nevezéktant készítünk hozzájuk
			
			if(strstr(trim($mezo[2]), "|", true)) $nam1 = str_replace("entrez gene/locuslink:", "", strstr(trim($mezo[2]), "|", true));
			else $nam1 = trim($mezo[2]);			
			if(strstr(trim($mezo[3]), "|", true)) $nam2 = str_replace("entrez gene/locuslink:", "", strstr(trim($mezo[3]), "|", true));
			else $nam2 = trim($mezo[3]);
			
			if(!array_key_exists($feh1, $db_biogrid_names)) $db_biogrid_names[$feh1] = $nam1;
			if(!array_key_exists($feh2, $db_biogrid_names)) $db_biogrid_names[$feh2] = $nam2;

			if(!array_key_exists($feh1, $lekeres_lista_geneid_num)) $db_biogrid_names[$feh1]++;
			if(!array_key_exists($feh2, $lekeres_lista_geneid_num)) $db_biogrid_names[$feh2]++;

			
			$sor1++;
		
			
			}	
	}
	

/* EREDMÉNYEK KÉSZÍTÉSE */

$eredmeny = array();
$num1 = 0;
$num2 = 0;
/* KERESÉS 1. KÖR BIOGRID */

foreach($lekeres_lista_geneid as $naam => $geneid) {

	if(array_key_exists($geneid, $db_biogrid)) {
	
		foreach($db_biogrid[$geneid] as $sid => $geneid2) {

			$num2++;

			if(!in_array($geneid2, $lekeres_lista_geneid)) continue;

			$num1++;
		
			$sor = array( $db_biogrid_names[$geneid], $geneid, $db_biogrid_names[$geneid2], $geneid2);
			$eredmeny[] = $sor;
		
		}	
		
	}
} 



print $num1 . "<BR>";
print $num2 . "<BR>";

/* RESULT */


print "<textarea>\n";

foreach($eredmeny as $sid => $parray){
	
	print $parray[0] . ";" . $parray[1] . ";" . $parray[2] . ";" . $parray[3] . "\n";

}
print "\n\n\n";
foreach ($lekeres_lista_geneid_num as $kii => $ertek) {
	if($ertek < 1) print $lekeres_lista_geneid_naam[$kii].";".$kii."\n";
}

print "\$lekerlist = array(";
foreach ($lekeres_lista_geneid as $kii => $value) {
	print "\"$value\",";
}
print ");";

print "</textarea>\n<BR>";
print "! GAME OVER !";

?>