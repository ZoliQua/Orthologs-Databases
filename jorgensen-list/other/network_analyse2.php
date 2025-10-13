<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$db_taxid = 559292;
	$lekeres = "SP_interact_all.csv";
	$fajl1 = "SP_biogrid_list.txt";
	
	$hiba = "";
	$szetszed = "\n";
	
	$fajl_beolvas0 = fopen($lekeres,"r");
	if(!$fajl_beolvas0) $hiba .= "Nem tudtam beolvasni a <b>". $lekeres ."</b> fájlt (lekérő) hozzáadásra!";
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>".$fajl1."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

/* 0. kör Keresési lista betöltése a $lekeres fájlból, típusa: csv;

	ennek felépítése a következő:	
	Protein Name, UniProt KB, RefSeq 1, Entrez Gene iD */
	
	$fajl_tartalom = fread($fajl_beolvas0, filesize($lekeres));
	$ujsor = explode($szetszed,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);
	
	$sor = 0;
	$gene_list = array();
	$lekeres_lista_geneid = array();	
	$lekeres_lista_nevek = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
	
		$sor++;
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode(";",$sor_tartalom);

			if(!array_key_exists(trim($mezo[1]), $lekeres_lista_geneid)) $lekeres_lista_geneid[trim($mezo[1])] = array(trim($mezo[3]));
			elseif (!in_array(trim($mezo[3]), $lekeres_lista_geneid[trim($mezo[1])])) $lekeres_lista_geneid[trim($mezo[1])][] = trim($mezo[3]);

			if(!array_key_exists(trim($mezo[1]), $lekeres_lista_nevek)) $lekeres_lista_nevek[trim($mezo[1])] = trim($mezo[0]);	
			if(!array_key_exists(trim($mezo[3]), $lekeres_lista_nevek)) $lekeres_lista_nevek[trim($mezo[3])] = trim($mezo[2]);

			if (!in_array(trim($mezo[1]), $gene_list)) $gene_list[] = trim($mezo[1]);
			if (!in_array(trim($mezo[3]), $gene_list)) $gene_list[] = trim($mezo[3]);

			}	
	}
	
/* 1. kör BIOGRID adatbázis építése - Entrez Gene iD alapján (UniProt KB oldaláros másolva) */	
	
	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);
	
	$sor = 0;
	$valodi_nev = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		$sor++;	
			
		if (empty($sor_tartalom) OR $sor == 1) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);						
			$valodi_nev[trim($mezo[1])] = trim($mezo[0]);		
			
			}	
	}
	

/* EREDMÉNYEK KÉSZÍTÉSE */

$eredmeny = array();
$kapcsolatok = array();
$kapcsolatok_prot_inside = array();

/* KERESÉS 1. KÖR BIOGRID */

foreach($lekeres_lista_geneid as $id1 => $arri) {


		foreach($arri as $num => $id2) {

			if(!array_key_exists($id1, $kapcsolatok)) $kapcsolatok[$id1] = 1;
			else $kapcsolatok[$id1]++;

			if(!array_key_exists($id2, $kapcsolatok)) $kapcsolatok[$id2] = 1;
			else $kapcsolatok[$id2]++;

			if(array_key_exists($id1, $valodi_nev) OR array_key_exists($id2, $valodi_nev)) {

				if(array_key_exists($id1, $valodi_nev)){

					if(array_key_exists($id2, $kapcsolatok_prot_inside))	$kapcsolatok_prot_inside[$id2]++;
					else $kapcsolatok_prot_inside[$id2] = 1;

				}

				if(array_key_exists($id2, $valodi_nev)) {

					if(array_key_exists($id1, $kapcsolatok_prot_inside))	$kapcsolatok_prot_inside[$id1]++;
					else $kapcsolatok_prot_inside[$id1] = 1;

				}

			}		
		
		}			
} 

/* RESULT */

arsort($kapcsolatok);

print "KAPCS TELJES CSV<BR><textarea>\n";

foreach($kapcsolatok as $sid => $numero){

	if(!array_key_exists($sid, $valodi_nev)) continue;
	
	print $valodi_nev[$sid] . ";" . $numero . "\n";

}

print "</textarea>\n<BR>";


$kapcsolatok2 = array();

foreach($lekeres_lista_geneid as $id1 => $arri) {


		foreach($arri as $num => $id2) {

			if($kapcsolatok[$id1] < 2) continue;
			elseif($kapcsolatok[$id2] < 2) continue;

			if(!array_key_exists($id1, $kapcsolatok2)) $kapcsolatok2[$id1] = 1;
			else $kapcsolatok2[$id1]++;

			if(!array_key_exists($id2, $kapcsolatok2)) $kapcsolatok2[$id2] = 1;
			else $kapcsolatok2[$id2]++;
		
		}			
} 
arsort($kapcsolatok2);

print "KAPCS NEIGHBOUR #2<BR><textarea>\n";

foreach($kapcsolatok2 as $sid => $numero){

	if(!array_key_exists($sid, $valodi_nev)) continue;
	
	print $valodi_nev[$sid] . ";" . $numero . "\n";

}

print "</textarea>\n<BR>";
print "KAPCS CSV<BR><textarea>\n";

foreach($lekeres_lista_geneid as $id1 => $arri) {


		foreach($arri as $num => $id2) {

			if($kapcsolatok[$id1] < 2 AND !array_key_exists($id1, $valodi_nev)) continue;
			elseif($kapcsolatok[$id2] < 2 AND !array_key_exists($id2, $valodi_nev)) continue;

			print $id1 . ";" . $id2 . "\n";
		
		}			
} 
print "</textarea>\n<BR>";




print "! GAME OVER !";

?>