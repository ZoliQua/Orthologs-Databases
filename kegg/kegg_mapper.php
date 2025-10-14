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

	$fajl1 = $f1 . "kegg_pathways.txt";
	$fajl2 = $f1 . "kegg_pathway_list.txt";
	$fajl3 = $f3 . "kegg_pathways_uniprot.tsv";
	$fajl4 = $f1 . "kegg_uniprot2kegg.txt";
	
	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl3 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas4 = fopen($fajl4,"r");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl4 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* BEOLVASÁS első fájl: (1) KEGG_ID (2) PATHWAY_ID (3) Species */

	$row_kegg_ids = array();

	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$kegg_id = trim($mezo[0]);
		$pathway_id = trim($mezo[1]);
		$species = trim($mezo[2]);
		
		if(! array_key_exists( $kegg_id , $row_kegg_ids) ) $row_kegg_ids[$kegg_id] = array($pathway_id);
		else $row_kegg_ids[$kegg_id][] = $pathway_id;
	}

	fclose($fajl_beolvas1);

/* BEOLVASÁS második fájl: (1) KEGG_PATHWAY_ID(2) PATHWAYS_DESC (3) Species */

	$pathway_term_info = array();

	$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
	$ujsor = explode($szetszed2,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$pathway_id = trim($mezo[0]);
		$pathway_desc = trim($mezo[1]);
		$species = trim($mezo[2]);

		$pathway_term_info[$pathway_id] = $pathway_desc . "\t" . $species;
	}

	fclose($fajl_beolvas2);

/* BEOLVASÁS harmadik fájl: (1) UniProt ID (2) KEGG ID (3) Species */

	$uniprot_ids = array();

	$fajl_tartalom = fread($fajl_beolvas4, filesize($fajl4));
	$ujsor = explode($szetszed2,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		if ( empty($sor_tartalom) ) continue;
		
		$mezo = explode("\t",$sor_tartalom);

		$uniprot_id = trim($mezo[0]);
		$kegg_id = trim($mezo[1]);
		//$species = trim($mezo[2]);

		if(! array_key_exists( $kegg_id , $uniprot_ids) ) $uniprot_ids[$kegg_id] = array($uniprot_id);
		else $uniprot_ids[$kegg_id][] = $uniprot_id;
	}

	fclose($fajl_beolvas4);

/* RESULT  */

	$sor = 0;
	$printelni = "";
	$swiss = "SwissProt";
	$trembl = "TrEMBL";

	foreach ($row_kegg_ids as $kegg_id => $kegg_array) {

		foreach ($kegg_array as $num => $pathway_id) {

			$sor++;
		
			if(array_key_exists( $pathway_id, $pathway_term_info) && array_key_exists( $kegg_id, $uniprot_ids)) {

				foreach ($uniprot_ids[$kegg_id] as $num2 => $this_uniprot) {
					
					$this_row = "";
					$this_row .= $this_uniprot . "\t";
					$this_row .= $kegg_id . "\t";
					$this_row .= $pathway_id . "\t";
					$this_row .= $pathway_term_info[$pathway_id] . "\t";
					$this_row .= "http://www.genome.jp/dbget-bin/www_bfind_sub?mode=bfind&max_hit=1000&locale=en&serv=kegg&dbkey=genes&keywords=".$kegg_id."&page=1" . "\t";
					$this_row .= "KEGG" . "\n";

					$printelni .= $this_row;
				}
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