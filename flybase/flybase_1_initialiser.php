<HTML><?php

/* (c) Zoltán Dul 2014 */
/* FlyBase Handler */
/* File (1) initialiser */


error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */

	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";

	$fajl1a = $f1 . "pmid_fbgn_uniprot_fb_2015_05.tsv";
	$fajl1b = $f1 . "fbgn_fbtr_fbpp_fb_2015_05.tsv";
	$fajl3a = $f2 . "FBgn_to_uniprot_OUTPUT.csv";
	$fajl3b = $f2 . "FBgn_FBtr_FBpp_OUTPUT.csv";

function Futtat($mezok, $fajl1, $fajl2, $num) {

	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$hiba = "";

	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"w");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	if($hiba != "") die($hiba);

	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	$orig_sor = count($ujsor);

	/* RESULT  */

	$sor = 0;
	$printelni = "";
	$pairs = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;

		if ( empty($sor_tartalom) OR $sor < $num) continue;	
		$mezo = explode("\t",$sor_tartalom);

		$key = "";
		foreach ($mezok as $key => $v) $key .= ( (array_key_exists($v, $mezo)) ? trim($mezo[$v]) . "-" : "");
		$key = substr($key, 0, -1);

		if(! array_key_exists($key, $pairs)) $pairs[$key] = true;
		else continue;

		$this_row = "";
		foreach ($mezok as $key => $v) $this_row .= ( (array_key_exists($v, $mezo)) ? trim($mezo[$v]) . ";" : "");
		$this_row = substr($this_row, 0, -1) . "\n";

		$printelni .= $this_row;	

		if( ($sor % 500) == 0){

			fwrite($fajl_beolvas2, $printelni);
			$printelni = "";
		}	

	}

	fwrite($fajl_beolvas2, $printelni);
	fclose($fajl_beolvas1);
	fclose($fajl_beolvas2);

	print "Az <B>$fajl1</B> eredeti <B>$orig_sor</B> sorábol <B>$sor</B> keszult! :)<BR><BR>";
	return true;
}

Futtat(array(2, 4), $fajl1a, $fajl3a, 6);
Futtat(array(0, 1, 2), $fajl1b, $fajl3b, 7);

?></html>