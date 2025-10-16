<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */

	$fajl1 = "coorthologs.txt";
	$fajl2 = "inparalogs.txt";
	$fajl3 = "orthologs.txt";

function OrthoMCL_Lekero($fajl){

	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$f1 = "source/";
	$f2 = "output/";

	$fajl2 = $f1 . str_replace(".txt", "_SELECTED_OUTPUT.csv", $fajl);

	$fajl_beolvas = fopen($f1 . $fajl,"r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1 . $fajl . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
	/* beolvasása */

	$fajl_tartalom = fread($fajl_beolvas, filesize($f1 . $fajl));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	$orig_sor = count($ujsor);
	$fajok = array("atha", "dmel", "hsap", "scer", "spom", "ncra", "cele", "drer");

	/* RESULT  */

	$sor = 0;
	$printelni = "";

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);		
		$elso = explode("|", $mezo[0]);
		$maso = explode("|", $mezo[1]);

		if(!in_array(trim($elso[0]), $fajok)) continue;
		if(!in_array(trim($maso[0]), $fajok)) continue;

		$printelni .= trim($elso[0]).";".trim($elso[1]).";".trim($maso[0]).";".trim($maso[1]).";".str_replace(".", ",", trim($mezo[2]))."\n";
		$sor++;

		if( ($sor % 500) == 0){
			fwrite($fajl_beolvas2, $printelni);
			$printelni = "";
		}
	}

	if($printelni != "") fwrite($fajl_beolvas2, $printelni);

	fclose($fajl_beolvas);
	fclose($fajl_beolvas2);

	return "Az eredeti <B>$orig_sor</B> -bol <B>$sor</B> keszult! :)<BR>\n";
}

print OrthoMCL_Lekero($fajl1);
print OrthoMCL_Lekero($fajl2);
print OrthoMCL_Lekero($fajl3);

?>