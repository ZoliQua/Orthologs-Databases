<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$f1 = "source/";
	$f2 = "output/";

	$fajl = "groups_OrthoMCL-5.txt";
	
	$fajl_beolvas = fopen($f1.$fajl,"r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($f1.str_replace(".txt", "_byGroup_OUTPUT.csv", $fajl),"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($f1.str_replace(".txt", "_byProtein_OUTPUT.csv", $fajl),"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* beolvasása */

$fajl_tartalom = fread($fajl_beolvas, filesize($f1.$fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$orig_sor = count($ujsor);
$fajok = array("atha", "dmel", "hsap", "scer", "spom", "ncra", "cele", "drer");

/* RESULT  */

$sor = 0;
$printelni = "";
$letezes = array();
$letezes_n = 0;
$mivagyunk = array();
print "<textarea>\n";

foreach ($ujsor as $sor_id => $sor_tartalom) {

	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode(" ",$sor_tartalom);

	$azi = substr(trim($mezo[0]), 0, -1);
	$this_row = $azi . ";";

	foreach ($mezo as $n => $m) {
		if($n == 0) continue;
		$e = explode("|", trim($m));
		if(!in_array(trim($e[0]), $fajok)) continue;

		//if(!in_array($e[1], $letezes)) $letezes[] = $e[1];
		//else $letezes_n++;
		//iszonyatosan belassítja!

		if(!array_key_exists($e[1], $mivagyunk)) $mivagyunk[$e[1]] = $azi;
		else $letezes_n++;

		$this_row .= $e[0]."|".$e[1] . "\t";
	}

	if($this_row == $azi.";") continue;
	$this_row = substr($this_row, 0, -2)."\n";

	print $this_row;
	$printelni .= $this_row;

	$sor++;

	if( ($sor % 500) == 0){

		fwrite($fajl_beolvas2, $printelni);
		$printelni = "";

	}

}
fwrite($fajl_beolvas2, $printelni);

print "</textarea>\n<BR>";

print "<textarea>\n";
$printelni = "";
$sor2=0;
foreach ($mivagyunk as $p => $v) {

	$this_row = $p . ";" . $v . "\n";
	$printelni .= $this_row;
	print $this_row;

	if( ($sor2 % 500) == 0){

		fwrite($fajl_beolvas3, $printelni);
		$printelni = "";

	}
	$sor2++;
}

fwrite($fajl_beolvas3, $printelni);

print "</textarea>\n<BR>";
print "Az eredeti <B>$orig_sor</B> -bol <B>$sor</B> keszult! :) NINCS benne $letezes_n";
?>