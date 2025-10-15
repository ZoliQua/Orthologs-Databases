<?php

/* (c) Dúl Zoltán 2013 */
/* BIOGRID ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$lekeres = "SP_biogrid_list.txt";
	$fajl1 = "mitocheck.csv";
	$fajl2 = "mitocheck_to_unip.csv";
	$fajl3 = "HS_unip_list.csv";

class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $fajl_teljes;
	public $fajl_tomb;

	public function FajlBeolvas($fajl, $t) {

		$hiba = "";
		
		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$sor = 0;
		$lekeres_lista = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
		
			$sor++;				
			if ( empty($sor_tartalom) ) continue;
			else {			
				$mezo = explode(";",$sor_tartalom);
				if($t == 1) {
					if(!array_key_exists(trim($mezo[1]), $lekeres_lista)) $lekeres_lista[trim($mezo[1])] = array(trim($mezo[0]));
					else $lekeres_lista[trim($mezo[1])][] = trim($mezo[0]);
				}
				else {
					if(!array_key_exists(trim($mezo[0]), $lekeres_lista)) $lekeres_lista[trim($mezo[0])] = array(trim($mezo[1]));
					else $lekeres_lista[trim($mezo[0])][] = trim($mezo[1]);
				}
			}	
		}		
		$this->fajl_teljes = $fajl_tartalom;
		$this->fajl_tomb = $lekeres_lista;
	}

}	

$mitocheck = new FajlBeolvas($fajl1, 0);
$mito2unip = new FajlBeolvas($fajl2, 1);
$jorgensen = new FajlBeolvas($fajl3, 1);

$arri = $mito2unip->fajl_tomb;
$mitocheck_list = array();

foreach ($arri as $unip => $ensg) {
	if(array_key_exists($unip, $jorgensen->fajl_tomb)) $mitocheck_list[] = $unip;
}

foreach($mitocheck_list as $n => $v) print $v . "<BR>";

print "???";
	

/* EREDMÉNYEK KÉSZÍTÉSE */

/* RESULT */


?>