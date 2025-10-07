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

	$fajl1 = $f1 . "goterm_species_merged.txt";
	$fajl2 = $f1 . "goterm_list_merged.txt";
	$fajl3 = $f3 . "goterm_uniprot.tsv";
	$fajl4 = $f1 . "uniprot_species_merged.txt";
	
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl3 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas4 = fopen($fajl4,"r");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl4 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* BEOLVASÁS első fájl: (1) Protein (2) GO_Term (3) Species */

	$row_go_terms = array();
	$row_species = array();

	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$protein = trim($mezo[0]);
		$go_term = trim($mezo[1]);
		$species = trim($mezo[2]);

		if(! array_key_exists( $protein , $row_species) ) $row_species[$protein] = $species;
		
		if(! array_key_exists( $protein , $row_go_terms) ) $row_go_terms[$protein] = array($go_term);
		else $row_go_terms[$protein][] = $go_term;
	}

	fclose($fajl_beolvas1);

/* BEOLVASÁS második fájl: (1) GO_Term_ID (2) GO_Term_Name (3) GO_Term_Description */

	$go_term_info = array();

	$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
	$ujsor = explode($szetszed2,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$go_id = trim($mezo[0]);
		$go_name = trim($mezo[1]);
		$go_desc = trim($mezo[2]);

		$go_term_info[$go_id] = $go_name . "\t" . $go_desc;
	}

	fclose($fajl_beolvas2);

/* BEOLVASÁS harmadik fájl: (1) Protein ID (2) UniProt ID (3) UniProt ID Type (4) Species */

	$uniprot_ids = array();

	$fajl_tartalom = fread($fajl_beolvas4, filesize($fajl4));
	$ujsor = explode($szetszed2,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$regular_id = trim($mezo[0]);
		$uniprot_id = trim($mezo[1]);
		$uniprot_type = trim($mezo[2]);
		$species = trim($mezo[3]);

		if(! array_key_exists( $regular_id , $uniprot_ids) ) $uniprot_ids[$regular_id] = array($uniprot_type => array($uniprot_id));
		elseif(! array_key_exists( $uniprot_type , $uniprot_ids[$regular_id]) ) $uniprot_ids[$regular_id][$uniprot_type] = array($uniprot_id);
		else $uniprot_ids[$regular_id][$uniprot_type][] = $uniprot_id;
	}

	fclose($fajl_beolvas4);

/* RESULT  */

	$sor = 0;
	$printelni = "";
	$swiss = "SwissProt";
	$trembl = "TrEMBL";

	foreach ($row_go_terms as $protein => $go_term_array) {

		foreach ($go_term_array as $num => $go_term) {

			$sor++;

			// Ez jó lesz ath, sce, spo, dme -re viszont hsa-ra nem mert ott név van megadva!			
			if(array_key_exists( $go_term, $go_term_info) && array_key_exists( $protein, $uniprot_ids)) {

					$uniprot = array();

					if(array_key_exists($swiss, $uniprot_ids[$protein])) {

						foreach ($uniprot_ids[$protein][$swiss] as $num2 => $this_uniprot) $uniprot[] = $this_uniprot;
					}
					else {
						foreach ($uniprot_ids[$protein][$trembl] as $num2 => $this_uniprot) $uniprot[] = $this_uniprot;
					}

					foreach ($uniprot as $num2 => $this_uniprot) {
					
						$this_row = "";
						$this_row .= $this_uniprot . "\t";
						$this_row .= $go_term . "\t";
						$this_row .= $go_term_info[$go_term] . "\t";
						$this_row .= $row_species[$protein] . "\n";

						$printelni .= $this_row;
					}

			}

			// Ez meg jó lesz hsa-ra		
			elseif( array_key_exists( $go_term, $go_term_info) ) {

					if($row_species[$protein] != "H.sapiens") continue;

					$this_row = "";
					$this_row .= $protein . "\t";
					$this_row .= $go_term . "\t";
					$this_row .= $go_term_info[$go_term] . "\t";
					$this_row .= $row_species[$protein] . "\n";

					$printelni .= $this_row;
			}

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