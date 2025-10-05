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
				else $lekeres_lista[trim($mezo[0])] = trim($mezo[$onlyone]);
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
	$fajl2a = "euNOG.members.processed.tsv"; 
	$fajl2b = "euNOG.annotations.tsv";
	$fajl3 = "eggNOG_merged.csv";
	$fajl4 = "eggNOG_clusters.csv";
	$fajl5 = "eggNOG_query_list.csv";

	$fajl01 = "at_tair_to_uniprot.csv";
	$fajl02 = "dm_FBpp_to_uniprot.csv";
	$fajl03 = "hs_ensp_to_uniprot.csv";
	$fajl04 = "sc_sgd_to_uniprot.csv";
	$fajl05 = "sp_pombase_to_uniprot.csv";
	$fajl06 = "all_uniprot_to_entrez.csv";
	$fajl07 = "ce_wormbase_to_uniprot.csv";
	$fajl08 = "dr_ensembl_to_uniprot.csv";
	$fajl09 = "ec_to_uniprot.csv";
	$fajl10 = "tt_to_uniprot.csv";
	
	$fajl_beolvas = fopen($f1.$fajl1,"r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($f1.$fajl2a,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl2a . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($f2.$fajl3,"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl3 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas4 = fopen($f2.$fajl4,"w+");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl4 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas5 = fopen($f2.$fajl5,"w+");
	if(!$fajl_beolvas5) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f2.$fajl5 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

	/* SOROZAT BEOLVAS */

$NOG_func = new FajlBeolvas($f1.$fajl2b, "\t", 4);
$NOG_desc = new FajlBeolvas($f1.$fajl2b, "\t", 5);

/* beolvasása 1 */
/* functional categories */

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

$fajl_tartalom = fread($fajl_beolvas2, filesize($f1.$fajl2a));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

$sor = 0;
$faj_nevek = array(3702 => "A.thaliana", 9606 => "H.sapiens", 4932 => "S.cerevisiae", 4896 => "S.pombe", 7227 => "D.melanogaster", 7955 => "D.rerio", 6239 => "C.elegans", 511145 => "E.coli", 300852 => "T.thermophilus");
$faj_hossz = array("ath" => 9, "hsa" => 12, "sce" => 7, "spo" => 14, "dme" => 7);
$groups = array();
$kiirom_lista = "";

$uniprot = array();
$uniprot["A.thaliana"] = new FajlBeolvas($f3.$fajl01);
$uniprot["D.melanogaster"] = new FajlBeolvas($f3.$fajl02);
$uniprot["H.sapiens"] = new FajlBeolvas($f3.$fajl03);
$uniprot["S.cerevisiae"] = new FajlBeolvas($f3.$fajl04);
$uniprot["S.pombe"] = new FajlBeolvas($f3.$fajl05);
$uniprot["C.elegans"] = new FajlBeolvas($f3.$fajl07);
$uniprot["D.rerio"] = new FajlBeolvas($f3.$fajl08);
$uniprot["E.coli"] = new FajlBeolvas($f3.$fajl09);
$uniprot["T.thermophilus"] = new FajlBeolvas($f3.$fajl10);

$entrez = new FajlBeolvas($f3.$fajl06);

foreach ($ujsor as $sor_id => $sor_tartalom) {

	$sor++;				
	if ( empty($sor_tartalom) || $sor == 1) continue;
	else {

		$mezo = explode("\t", $sor_tartalom);
		$mezo2 = explode(".", trim($mezo[1]));

		$group_id = strtoupper(trim($mezo[0]));		
		$faj = (int) trim($mezo2[0]);
		$protein_id = trim( str_replace( $faj . ".", "", $mezo[1] ) );

		if(! array_key_exists($faj, $faj_nevek)) continue;

		if(! array_key_exists($group_id, $groups)) {
			$groups[$group_id] = array();
			$groups[$group_id]["desc"] = ( (empty($NOG_desc->tomb[$group_id])) ? "n/a" : $NOG_desc->tomb[$group_id] );
			$groups[$group_id]["func"] = array();		
			$groups[$group_id]["memb"] = array();

			// $this_funkciok = $NOG_func->tomb[$group_id];
			// $str_array = str_split($this_funkciok);

			// foreach ($str_array as $n => $v) {			
			// 	if(array_key_exists($v, $funkciok)) $groups[$group_id]["func"][$v] = $funkciok[$v];
			// }		
		}

		$faj = $faj_nevek[$faj];

		//HUMAN OR DROSOPHILA
		if($faj == "H.sapiens" || $faj == "D.melanogaster" || $faj == "D.rerio" || $faj == "C.elegans") $protein_id = trim($protein_id);

		//CEREV
		elseif ($faj == "S.cerevisiae") $protein_id = substr(trim($protein_id), 0, 7);

		//ARABIDOPSIS OR POMBE
		elseif( ($faj == "A.thaliana" || $faj == "S.pombe") && (substr($protein_id, -2, 1) == ".")  ) $protein_id = trim(substr($protein_id, 0, -2));

		// EC & TT
		// elseif( ($faj == "E.coli" || $faj == "T.thermophilus") ) $protein_id = trim($mezo[1]);

		if(! array_key_exists($faj, $groups[$group_id]["memb"]) ) $groups[$group_id]["memb"][$faj] = array($protein_id);
		elseif(! in_array($protein_id, $groups[$group_id]["memb"][$faj]) ) $groups[$group_id]["memb"][$faj][] = $protein_id;

		//mit irjunk ki lista fájlba, megkell változtatni a fajt és kész!
		if($faj == "S.pombe") $kiirom_lista .= $protein_id . "\n";
		if( strlen($kiirom_lista) > 1000 ){

	 		fwrite($fajl_beolvas5, $kiirom_lista);
	 		$kiirom_lista = "";

 		}
	
	}

}
fclose($fajl_beolvas2);
fwrite($fajl_beolvas5, $kiirom_lista);

/*  PAIRING */

$volt = array();
$pairing = array();
$lekeresi = "";
$kiir = "";
$sor = 0;

foreach ($groups as $group_id => $group_arr) {

	foreach ($group_arr["memb"] as $faj => $faj_arr) {

		//if(! array_key_exists($faj, $volt)) $volt[$faj] = array();

		foreach ($faj_arr as $n => $this_id) {

			$this_id = strtoupper($this_id);

			if(! array_key_exists($this_id, $uniprot[$faj]->tomb) ) continue;
			if(! array_key_exists($uniprot[$faj]->tomb[$this_id], $volt)) $volt[$uniprot[$faj]->tomb[$this_id]] = array();

			foreach ($group_arr["memb"] as $faj2 => $faj2_arr) {

				if($faj == $faj2) continue;

				foreach ($faj2_arr as $n => $this_id2) {

					if(! array_key_exists($this_id2, $uniprot[$faj2]->tomb) ) continue;

					if(! in_array($uniprot[$faj2]->tomb[$this_id2], $volt[$uniprot[$faj]->tomb[$this_id]])) $volt[$uniprot[$faj]->tomb[$this_id]][] = $uniprot[$faj2]->tomb[$this_id2];
					else continue;

					$kiir .= $faj . ";" . $uniprot[$faj]->tomb[$this_id] . ";" . $faj2 . ";" . $uniprot[$faj2]->tomb[$this_id2] . ";" . "n/a" . ";" . $group_id . ";" . "eggNOG" . "\n";

					if( ($sor % 500) == 0){
 						fwrite($fajl_beolvas3, $kiir);
 						$kiir = "";
 					}

 					$sor++;
				}			

			}

		}

	}

	// $lekeresi .= $group_id . ";" . $group_arr["desc"] . ";";

	// foreach ($group_arr["func"] as $n => $function) $lekeresi .= $n . ": " . $function . "|";

	// $lekeresi = substr($lekeresi, 0, -1) . "\n";

	// if( strlen($lekeresi) > 1000){

 // 		fwrite($fajl_beolvas4, $lekeresi);
 // 		$lekeresi = "";

 // 	}
}

fwrite($fajl_beolvas3, $kiir);
fwrite($fajl_beolvas4, $lekeresi);

print "</textarea>\n<BR>";
print "Kiirva: <B>$sor</B>! :)";
?>

</body>
</html>