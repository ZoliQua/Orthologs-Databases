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

	public function FajlBeolvas($fajl, $separator = ";") {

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
				$lekeres_lista[trim($mezo[0])] = trim($mezo[1]);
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
	$f2 = "output/";
	$f3 = "mappings/";

	$fajl1 = "fun.txt";
	$fajl2 = "kog.txt"; 
	$fajl3 = "kog_merged.csv";
	$fajl4 = "kog_clusters.csv";

	$fajl01 = "at_tair_to_uniprot.csv";
	$fajl02 = "dm_gi_to_uniprot.csv";
	$fajl03 = "hs_gi_to_uniprot.csv";
	$fajl04 = "sc_sgd_to_uniprot.csv";
	$fajl05 = "sp_pombase_to_uniprot.csv";
	$fajl06 = "all_uniprot_to_entrez.csv";
	
	$fajl_beolvas = fopen($f1.$fajl1,"r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($f1.$fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($f2.$fajl3,"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl3 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas4 = fopen($f2.$fajl4,"w+");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl4 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

	/* SOROZAT BEOLVAS */

/* beolvasása 1 */

$fajl_tartalom = fread($fajl_beolvas, filesize($f1.$fajl1));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$funkciok = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {

	$sor++;				
	if ( empty($sor_tartalom) ) continue;
	elseif ( ! strpos($sor_tartalom, "[") ) continue;
	else $funkciok[substr($sor_tartalom, 2, 1)] = substr($sor_tartalom, 5);

}

fclose($fajl_beolvas);
	 
/* beolvasása 2 */

$fajl_tartalom = fread($fajl_beolvas2, filesize($f1.$fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$faj_nevek = array("ath" => "A.thaliana", "hsa" => "H.sapiens", "sce" => "S.cerevisiae", "spo" => "S.pombe", "dme" => "D.melanogaster");
$faj_hossz = array("ath" => 9, "hsa" => 12, "sce" => 7, "spo" => 14, "dme" => 7);
$groups = array();

$uniprot = array();
$uniprot["A.thaliana"] = new FajlBeolvas($f3.$fajl01);
$uniprot["D.melanogaster"] = new FajlBeolvas($f3.$fajl02);
$uniprot["H.sapiens"] = new FajlBeolvas($f3.$fajl03);
$uniprot["S.cerevisiae"] = new FajlBeolvas($f3.$fajl04);
$uniprot["S.pombe"] = new FajlBeolvas($f3.$fajl05);

$entrez = new FajlBeolvas($f3.$fajl06);

foreach ($ujsor as $sor_id => $sor_tartalom) {

	$sor++;				
	if ( empty($sor_tartalom) ) continue;
	elseif ( strpos($sor_tartalom, "]") ) {

		$mezo = explode(" ", $sor_tartalom);

		$index_description = stripos($sor_tartalom, substr(trim($mezo[2]), 0, 1));
		$index_id = stripos($sor_tartalom, "k");
		if ($index_id === false) continue;

		$group_id = strtoupper(substr($sor_tartalom, $index_id, 7));

		$groups[$group_id] = array();
		$groups[$group_id]["desc"] = trim(substr($sor_tartalom, $index_description));
		$groups[$group_id]["func"] = array();		
		$groups[$group_id]["memb"] = array();

		$this_funkciok = substr(trim($mezo[0]), 1, -1);
		$str_array = str_split($this_funkciok);

		foreach ($str_array as $n => $v) {			
			if(array_key_exists($v, $funkciok)) $groups[$group_id]["func"][$v] = $funkciok[$v];
		}
	}
	else {

		$mezo = explode(":  ", $sor_tartalom);

		$faj = trim($mezo[0]);

		if(!array_key_exists($faj, $faj_nevek)) continue;
		$id = trim(substr($mezo[1], 0, $faj_hossz[$faj]));

		$faj = $faj_nevek[$faj]; 

		$maeso = explode("_", $id);

		//HUMAN
		if($faj == "H.sapiens") {
			if(!strpos($id, "M")) $lekeresi = substr($maeso[0], 2);
			else $lekeresi = substr($maeso[0], 3);
		}

		//ARABIDOPSIS
		elseif($faj == "A.thaliana") $lekeresi = trim($id);

		//DROSOPHILA
		elseif($faj == "D.melanogaster") $lekeresi = trim($id);

		//CEREV
		elseif($faj == "S.cerevisiae") $lekeresi = trim($id);

		//POMBE
		elseif($faj == "S.pombe") $lekeresi = trim( $maeso[0] );

		$id = $lekeresi;	

		if(! array_key_exists($faj, $groups[$group_id]["memb"]) ) $groups[$group_id]["memb"][$faj] = array($id);
		elseif(! in_array($id, $groups[$group_id]["memb"][$faj]) ) $groups[$group_id]["memb"][$faj][] = $id;

	}

}
fclose($fajl_beolvas2);


/*  PAIRING */

$pairing = array();
$lekeresi = "";
$kiir = "";
$sor = 0;

foreach ($groups as $group_id => $group_arr) {

	foreach ($group_arr["memb"] as $faj => $faj_arr) {

		foreach ($faj_arr as $n => $this_id) {

			if(! array_key_exists($this_id, $uniprot[$faj]->tomb) ) continue;

			foreach ($group_arr["memb"] as $faj2 => $faj2_arr) {

				if($faj == $faj2) continue;

				foreach ($faj2_arr as $n => $this_id2) {

					if(! array_key_exists($this_id2, $uniprot[$faj2]->tomb) ) continue;

					$kiir .= $faj . ";" . $uniprot[$faj]->tomb[$this_id] . ";" . $faj2 . ";" . $uniprot[$faj2]->tomb[$this_id2] . ";" . "n/a" . ";" . $group_id . ";" . "KOG Cluster" . "\n";

					if( ($sor % 500) == 0){

 						fwrite($fajl_beolvas3, $kiir);
 						$kiir = "";

 					}

 					$sor++;
				}			

			}

		}

	}

	$lekeresi .= $group_id . ";" . $group_arr["desc"] . ";";

	foreach ($group_arr["func"] as $n => $function) $lekeresi .= $n . ": " . $function . "|";

	$lekeresi = substr($lekeresi, 0, -1) . "\n";

	if( strlen($lekeresi) > 1000){

 		fwrite($fajl_beolvas4, $lekeresi);
 		$lekeresi = "";

 	}
}

fwrite($fajl_beolvas3, $kiir);
fwrite($fajl_beolvas4, $lekeresi);

print "</textarea>\n<BR>";
print "Kiirva: <B>$sor</B>! :)";
?>

</body>
</html>