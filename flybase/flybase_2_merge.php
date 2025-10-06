<HTML><?php

/* (c) Zoltán Dul 2014 */
/* FlyBase Handler */
/* File (2) merger */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";

	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";

	$fajl1 = $f2 . "FBgn_FBtr_FBpp_OUTPUT.csv";
	$fajl2 = $f2 . "FBgn_to_uniprot_OUTPUT.csv";
	$fajl3 = $f2 . "FBgn_FBtr_FBpp_to_uniprot_OUTPUT.csv";
	
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl3 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása */

$uniprot = array();

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

foreach ($ujsor as $sor_id => $sor_tartalom) {

	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(";",$sor_tartalom);
	
	if(!array_key_exists(trim($mezo[0]), $uniprot)) $uniprot[trim($mezo[0])] = array(trim($mezo[1]));
	elseif(!in_array(trim($mezo[1]), $uniprot[trim($mezo[0])])) $uniprot[trim($mezo[0])][] = trim($mezo[1]);

}


$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$orig_sor = count($ujsor);

/* RESULT  */

$sor = 0;
$printelni = "";

foreach ($ujsor as $sor_id => $sor_tartalom) {

	if ( empty($sor_tartalom) ) continue;	
	$mezo = explode(";",$sor_tartalom);
	
	if(array_key_exists(trim($mezo[0]), $uniprot)) {

		foreach ($uniprot[trim($mezo[0])] as $n => $unip) {
			
			$this_row = $unip . ";" . trim($mezo[0]) . ";" . trim($mezo[1]) . ";" . trim($mezo[2]) . "\n";
			$printelni .= $this_row;
			$sor++;

			if( ($sor % 500) == 0){
				fwrite($fajl_beolvas3, $printelni);
				$printelni = "";
			}
		}
	}
}

fwrite($fajl_beolvas3, $printelni);
fclose($fajl_beolvas3);
print "Az eredeti <B>$orig_sor</B> -bol <B>$sor</B> keszult! :)";

?></html>