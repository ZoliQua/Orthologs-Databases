<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $fajl_teljes;
	public $fajl_tomb;

	public function FajlBeolvas($fajl, $separator = ";", $onlyone = false) {

		$hiba = "";
		
		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1, $fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2, $fajl_tartalom);
		
		$lekeres_lista = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
					
			if ( empty($sor_tartalom) ) continue;
			else {		
				$mezo = explode($separator, $sor_tartalom);
				if(!$onlyone) $lekeres_lista[trim($mezo[0])] = trim($mezo[1]);
				else $lekeres_lista[trim($mezo[0])] = trim(str_replace(trim($mezo[0]), "", $sor_tartalom));
			}	
		}
		fclose($fajl_beolvas);
		$this->teljes = $fajl_tartalom;
		$this->tomb = $lekeres_lista;
	}

}	

/* Kézzel az összes fájl behívása */
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";

	$fajl1 = $f1 . "pombe-merged.csv";
	$fajl2 = $f3 . "sizemut_pombe.csv";

	$fajl01 = $f2 . "sizemutants_merged.csv";

	$fajl_beolvas2 = fopen($fajl2,"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	 
/* beolvasása 2 */

$sor = 0;
$kiir = "";
$pombe = new FajlBeolvas($fajl1);
$uniprot = new FajlBeolvas($fajl01);

foreach ($pombe->tomb as $pombe_id => $pombe_info) {

	$sor++;		
	$kiir .= "S.pombe" . ";" . $uniprot->tomb[$pombe_id] . ";" . $pombe_id . ";" . $pombe_info . "\n";

	if( strlen($kiir) > 1000 ){
 		fwrite($fajl_beolvas2, $kiir);
 		$kiir = "";
		}
}


fwrite($fajl_beolvas2, $kiir);
fclose($fajl_beolvas2);

print "</textarea>\n<BR>";
print "Kiirva: <B>$sor</B>! :)";
?>

</body>
</html>