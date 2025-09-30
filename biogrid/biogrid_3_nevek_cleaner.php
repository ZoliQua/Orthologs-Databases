<?php

/* (c) Dúl Zoltán 2013, 2014, 2015 */
/* BioGrid Handler - NEVEK (3) file cleaner */

include_once("biogrid__includer.php");

$time = new TimR();

/* Kézzel öszeállított keresési lista behívása */
		
	$f1 = "source/";
	$f3 = "output/";
	$ext = ".csv";

	//BioGRID & INTACT adatbázis PROCESSED filok
	$fajl1a = $f1 . "db_biogrid_processed.txt";
	$fajl1b = $f1 . "db_biogrid_identifiers_processed.txt";

	//FAJOK NEVEK & TAXID
	$faj = array();
	$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
	$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
	$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
	$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");
	$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");
	$faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "6239");
	$faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "7955");
	
	if(!isset($_GET["mit"])) $faj_nev = "sc";
	elseif(! array_key_exists( strtolower(trim($_GET["mit"])), $faj) ) $faj_nev = "sc";
	else $faj_nev = strtolower(trim($_GET["mit"]));
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";

	$fajl_beolvas1a = fopen($fajl1a,"r");
	if(!$fajl_beolvas1a) $hiba .= "Nem tudtam beolvasni a <b>".$fajl1a."</b> fájlt hozzáadásra!";
	$fajl_beolvas1b = fopen($fajl1b,"r");
	if(!$fajl_beolvas1b) $hiba .= "Nem tudtam beolvasni a <b>".$fajl1b."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

	print "<H1>". $faj[$faj_nev]["long"] ."</H1>";

/* BIOGRID IDENTIFIERS LISTA KÉSZÍTÉSE */
/* 1. kör BIOGRID ID -> UNIPROT ID fordítások (SWISSPROT / TREMBL)
	fájl típusa: txt
	separator: \t
	fájl felépítése: BioGrid ID; UniProt ID; Type; Species */

	$fajl_tartalom = fread($fajl_beolvas1b, filesize($fajl1b));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	$sor = 0;
	$unip_sw = "SWISSPROT";
	$unip_tr = "TREMBL";
	$db_biogrid_unip = array();
	$db_biogrid_unip_long = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		if ( empty($sor_tartalom) ) continue;
		else {

			$mezo = explode("\t",$sor_tartalom);

			// ha más a faj -> skip	
			if(trim($mezo[3]) != $faj[$faj_nev]["long"]) continue;

			$this_biogridID = trim($mezo[0]);
			$this_uniprotID = trim($mezo[1]);
			$this_type = trim($mezo[2]);

			//$db_biogrid_unip olyan tömb ami [BIOGRID_ID] : TÖMB ( UNIPROT ID ) -t tartalmaz
 			if(! array_key_exists($this_biogridID, $db_biogrid_unip)) $db_biogrid_unip[$this_biogridID] = array($this_uniprotID);
			else $db_biogrid_unip[$this_biogridID][] = $this_uniprotID;

			//$db_biogrid_unip_long olyan tömb ami [BIOGRID_ID] : [TYPE (SW/TR)] -> TÖMB ( UNIPROT ID ) -t tartalmaz
			if(! array_key_exists($this_biogridID, $db_biogrid_unip_long)) $db_biogrid_unip_long[$this_biogridID] = array( $this_type => array( $this_uniprotID ) );
			elseif(! array_key_exists($this_type, $db_biogrid_unip_long[$this_biogridID])) $db_biogrid_unip_long[$this_biogridID][$this_type] = array( $this_uniprotID );
			else $db_biogrid_unip_long[$this_biogridID][$this_type][] = $this_uniprotID;

			$sor++;
		}
	}

	fclose($fajl_beolvas1b);
	print "1. kör: A BIOGRID IDENTIFIERS, beolvasva & <b>". $sor ."</b> elemet tartalmaz<BR>";

/* BIOGRID DB BEOLVASÁSA */
/* 2. kör BIOGRID adatbázis építése - UniProt Protein iD alapján (UniProt KB oldaláros másolva) */	
	
	$fajl_tartalom = fread($fajl_beolvas1a, filesize($fajl1a));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);
	
	$sor = 0;
	$sor1 = 0;
	$db_biogrid_names = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		$sor++;	
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);
						
			//BioGRID csak physical interactionokat veszünk bele
			//if(trim($mezo[4]) != "physical") continue;
			//BioGRID csak ha megyegyezik a keresett taxid-nk
			if(trim($mezo[7]) != $faj[$faj_nev]["taxid"]) continue;
			//BioGRID LoW Throughput?
			//if(trim($mezo[5]) != "Low Throughput") continue;

			// változó készítése
			$gen1 = trim($mezo[0]);
			$gen2 = trim($mezo[1]);

			// nevezéktant készítünk hozzájuk							
			$nam1 = trim($mezo[2]);			
			$nam2 = trim($mezo[3]);

			// neveket belehelyezzük					
			if(!array_key_exists($gen1, $db_biogrid_names)) $db_biogrid_names[$gen1] = $nam1;
			if(!array_key_exists($gen2, $db_biogrid_names)) $db_biogrid_names[$gen2] = $nam2;
			
			$sor1++;		
		}	
	}

	fclose($fajl_beolvas1a);
	print "2. kör: A BioGRiD adatbázis beolvasva <b>".count($db_biogrid_names, COUNT_RECURSIVE)."</b> elemet tartalmaz<BR>";

/* KAPCSOLATOK ÖSSZEVETÉSE & EREDMÉNYEK KÉSZÍTÉSE */
/* 3. KÖR - EREDMÉNYEK KÉSZÍTÉSE */

	//EREDMÉNY
	$eredmeny = array();

	foreach ($db_biogrid_names as $gene => $name) {

		if(array_key_exists($gene, $db_biogrid_unip_long)) {

			foreach ($db_biogrid_unip_long[$gene] as $type => $uniprot_tomb) {

				foreach ($uniprot_tomb as $numero => $uniprot) {

					$this_row = $name . ";" . $gene . ";" . $uniprot . ";" . $type;
					$eredmeny[] = $this_row;
				}

			}
		}

		else {

			$this_row = $name . ";" . $gene . ";NONE;NONE";
			$eredmeny[] = $this_row;
		}
	}

	print "<H1>EREDMÉNYEK</H1>";

/* RESULT */

	print KiirOldalra("1.) BioGRID Nevek (". count($eredmeny) .")", $eredmeny, "nevek_list");

//GAME OVER
	print $time->End();
?>