<HTML><?php

/* (c) Zoltán Dul 2014 */
/* FlyBase Handler */
/* File (3) mapper */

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

	$fajl1 = $f1 . "curated_and_inferred_uniprot_2_pathways.txt";
	$fajl2 = $f1 . "uniprot_2_pathways.stid.txt";
	$fajl3 = $f3 . "reactome_pathways_uniprot.tsv";
	
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl3 . "</b> fájlt hozzáadásra!";

	if($hiba != "") die($hiba);
	
/* BEOLVASÁS első fájl: (1)-(2) UNIPROT_ID (3) PROCESS (4) LINK2Protein (5) Species */

	$rows_uncurated = array();
	$species_array = array();

	$fajok = array("S.cerevisiae", "S.pombe", "H.sapiens", "D.melanogaster", "A.thaliana");

	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed1, $fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2, $fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$uniprot_id = trim($mezo[0]);
		$process = explode("]: ", trim($mezo[2]));
		if(count($process) < 2) $process = array("[REACTOME", trim($mezo[2]));
		$link = trim($mezo[3]);
		$species = (string) trim($mezo[4]);

		$species_array[$uniprot_id] = $species;
		$rows_uncurated[$uniprot_id] = $process[0] . "]\t" . $process[1] . "\t" . $species . "\t" . $link;
	}

	fclose($fajl_beolvas1);

/* BEOLVASÁS második fájl: (1) UNIPROT_ID (2) PATHWAYS_ID (3) PATHWAYS_TYPE  (4) LINK2Pathways */

	$row_curated = array();
	$pathway_container = array();

	$skip = array("P07589", "P98133", "Q28083", "Q32S24", "P97260", "Q9QVY3", "P08125", "P12105", "Q3UP24", "Q3UX10", "Q9JJZ2", "P19941", "P02466", "P63259", "Q6AY56", "Q6P9T8", "Q6P9V9", "Q9PRI8");
	$tomerge = array("O14958", "P02533", "P13647", "P31415", "P34059", "P35247", "P68032", "P68133", "Q68CP4", "Q8IWL1", "Q8IWL2", "Q9BXX0", "Q9BZR6", "Q9NP85", "Q9NT22", "Q9Y6C2");

	$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$uniprot_id = trim($mezo[0]);
		$pathway_id = trim($mezo[1]);
		$type = trim($mezo[2]);
		$link = trim($mezo[3]);

		if(in_array($uniprot_id, $skip)) continue;
		if(! array_key_exists($uniprot_id, $species_array)) $species_array[$uniprot_id] = "H.sapiens";

		$pathway_container[$pathway_id] = $type . "\t" . $species_array[$uniprot_id] . "\t" . $link;

		if(! array_key_exists($uniprot_id, $row_curated)) $row_curated[$uniprot_id] = array($pathway_id);
		else $row_curated[$uniprot_id][] = $pathway_id;
	}

	fclose($fajl_beolvas2);

/* RESULT  */

	$sor = 0;
	$printelni = "";

	foreach ($rows_uncurated as $uniprot_id => $pr_link) {
		
		$sor++;

		if(! in_array($species_array[$uniprot_id], $fajok)) continue;

		$this_row = "";
		$this_row .= $uniprot_id . "\t";
		$this_row .= $uniprot_id . "\t";
		$this_row .= $pr_link . "\t";
		$this_row .= "REACTOME" . "\n";

		$printelni .= $this_row;

		if( ($sor % 500) == 0){
			fwrite($fajl_beolvas3, $printelni);
			$printelni = "";
		}
	}

	foreach ($row_curated as $uniprot_id => $array) {
		
		foreach ($array as $k => $pathway_id) {

			$sor++;

			if(! in_array($species_array[$uniprot_id], $fajok)) continue;

			$this_row = "";
			$this_row .= $uniprot_id . "\t";
			$this_row .= $uniprot_id . "\t";
			$this_row .= $pathway_id . "\t";
			$this_row .= $pathway_container[$pathway_id] . "\t";
			$this_row .= "REACTOME" . "\n";

			$printelni .= $this_row;

			if( ($sor % 500) == 0){
				fwrite($fajl_beolvas3, $printelni);
				$printelni = "";
			}

		}
	}

	fwrite($fajl_beolvas3, $printelni);
	fclose($fajl_beolvas3);

print "A lekérés <B>$sor</B> eredménnyel zárult. :)";
?></HTML>