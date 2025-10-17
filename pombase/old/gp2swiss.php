<?php

/* (c) Dúl Zoltán 2012, 2014 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */
	
	$fajl = $f1 . "gp2swiss_source.txt";
	$fajl2 = $f1 . "gp2swiss_output.txt";
	
	$fajl_beolvas1 = FajlBeolvas($fajl,"r");
	$fajl_beolvas2 = FajlBeolvas($fajl2,"w+");

	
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

/* RESULT  */

$eredmeny = array();
$sor = 0;
$sor2 = 0;
print "<textarea>\n";

$print_out = "";

foreach ($pombe as $elem1 => $arr) {

		$sor++;

		foreach ($arr as $num2 => $elem2){
			$sor2++;
			$print_out .= $elem1.";".$elem2."\n";
		}  
		//print ";". count($pombe[(trim($orf))]);
}

fwrite($fajl_beolvas2, $print_out);

print "</textarea>\n<BR>";
print $sor . " - ". $sor2;

print $time->End();
?>