<?php

/* (c) Dúl Zoltán 2013, 2014, 2015 */
/* BIOGRID & IntAct ADATBÁZISOKBÓL kapcsolatok lekérése adott UniProtKB ID-k alapján */

include_once("biogrid__includer.php");

$time = new TimR();

/* Kézzel öszeállított keresési lista behívása */
		
	$f1 = "source/";
	$f3 = "output/";
	$ext = ".csv";

	//BioGRID & INTACT adatbázis PROCESSED filok
	$fajl1a = $f1 . "db_biogrid_processed.txt";
	$fajl1b = $f1 . "db_biogrid_identifiers_processed.txt";
	$fajl1c = $f1 . "db_intact_processed.txt";

	//FAJOK NEVEK & TAXID
	$faj = array();
	$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
	$faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "6239");
	$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
	$faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "7955");
	$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");
	$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
	$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");
	
	if(!isset($_GET["mit"])) $faj_nev = "sc";
	elseif(! array_key_exists( strtolower(trim($_GET["mit"])), $faj) ) $faj_nev = "sc";
	else $faj_nev = strtolower(trim($_GET["mit"]));

	$lekeres = $f1 . "ProteinList_" . $faj[$faj_nev]["lil"] . "_mutants.csv";
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	
	$fajl_beolvas0 = fopen($lekeres,"r");
	if(!$fajl_beolvas0) $hiba .= "Nem tudtam beolvasni a <b>". $lekeres ."</b> fájlt (lekérő) hozzáadásra!";
	$fajl_beolvas1a = fopen($fajl1a,"r");
	if(!$fajl_beolvas1a) $hiba .= "Nem tudtam beolvasni a <b>".$fajl1a."</b> fájlt hozzáadásra!";
	$fajl_beolvas1b = fopen($fajl1b,"r");
	if(!$fajl_beolvas1b) $hiba .= "Nem tudtam beolvasni a <b>".$fajl1b."</b> fájlt hozzáadásra!";
	$fajl_beolvas1c = fopen($fajl1c,"r");
	if(!$fajl_beolvas1c) $hiba .= "Nem tudtam beolvasni a <b>".$fajl1c."</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

	print "<H1>". $faj[$faj_nev]["long"] ."</H1>";

/* BIOGRID LEKERÉSI LISTA KÉSZÍTÉSE */
/* UNIPROT ID-k beolvasása */
/* 0. kör Keresési lista betöltése a $lekeres fájlból,
	fájl típusa: txt
	separator: ";"
	fájl felépítése: Protein Systematic ID, UniProt iD */
	
	$fajl_tartalom = fread($fajl_beolvas0, filesize($lekeres));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);
	
	$sor = 0;
	$protLIST_lekeres = array();
	$protLIST_lekeres_num = array();
	$protLIST_lekeres_naam = array();
	$protLIST_lekeres_type = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;
			
		if ( empty($sor_tartalom) || $sor == 1) continue;
		else {
		
			$mezo = explode(";",$sor_tartalom);

			$protein_name = trim($mezo[0]);
			$sys_id = trim($mezo[1]);
			$unip_id = trim($mezo[2]);
			$type = trim($mezo[3]);

			if(!in_array($unip_id, $protLIST_lekeres)) $protLIST_lekeres[] = $unip_id;
			if(!array_key_exists($unip_id, $protLIST_lekeres_num)) $protLIST_lekeres_num[$unip_id] = 0;

			if(! array_key_exists($unip_id, $protLIST_lekeres_naam) ) $protLIST_lekeres_naam[$unip_id] = array( $sys_id );
			else $protLIST_lekeres_naam[$unip_id][] = $sys_id;

			if(! array_key_exists($unip_id, $protLIST_lekeres_type) ) $protLIST_lekeres_type[$unip_id] = $type;

		}	
	}

	fclose($fajl_beolvas0);
	print "0. kör: A LEKÉRÉSI LISTA, beolvasva & <b>".$sor."</b> sort, <b>".count($protLIST_lekeres)."</b> egyedi UniProt ID elemet tartalmaz.<BR>";

/* INTACT DB BEOLVASÁSA */
/* 1. kör INTACT adatbázis építése  */	

	$fajl_tartalom = fread($fajl_beolvas1c, filesize($fajl1c));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	$sor_intact = 0;
	$db_intact = array();
	$db_intact_list = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);

			// ha más a taxid skip					
			if(trim($mezo[3]) != $faj[$faj_nev]["taxid"]) continue;
			
			$feh1 = trim($mezo[0]);
			$feh2 = trim($mezo[1]);

			$db_intact_list[$feh1] = $feh1;
			$db_intact_list[$feh2] = $feh2;

			// oda-vissza behelyezzük a $db_intact tömbbe a kapcsolatokat uniprot ID alapján
			if(array_key_exists($feh1, $db_intact)) {
				if(!in_array($feh2, $db_intact[$feh1])) $db_intact[$feh1][] = $feh2;
			}
			else $db_intact[$feh1] = array($feh2);
			
			if(array_key_exists($feh2, $db_intact)) {
				if(!in_array($feh1, $db_intact[$feh2])) $db_intact[$feh2][] = $feh1;
			}
			else $db_intact[$feh2] = array($feh1);

			$sor_intact++;			
		}	
	}

	fclose($fajl_beolvas1c);
	print "1. kör: Az IntAct adatbázis, beolvasva & <b>". $sor_intact ."</b> elemet tartalmaz<BR>";
	

/* BIOGRID IDENTIFIERS LISTA KÉSZÍTÉSE */
/* 2. kör BIOGRID ID -> UNIPROT ID fordítások (SWISSPROT / TREMBL)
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
	$db_biogrid_unip_rev = array();	
	$db_biogrid_unip_type = array();	

	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		if ( empty($sor_tartalom) ) continue;
		else {

			$mezo = explode("\t",$sor_tartalom);

			// ha más a faj -> skip	
			if(trim($mezo[3]) != $faj[$faj_nev]["long"]) continue;

			$this_biogridID = trim($mezo[0]);
			$this_uniprotID = trim($mezo[1]);
			$this_type = trim($mezo[2]);

			//ha nincs intactban nem kell
			if(!array_key_exists($this_uniprotID, $db_intact_list)) continue;

			//$db_biogrid_unip olyan tömb ami [BIOGRID_ID] : TÖMB ( UNIPROT ID ) -t tartalmaz
 			if(! array_key_exists($this_biogridID, $db_biogrid_unip)) $db_biogrid_unip[$this_biogridID] = array($this_uniprotID);
			else $db_biogrid_unip[$this_biogridID][] = $this_uniprotID;

			//$db_biogrid_unip_long olyan tömb ami [BIOGRID_ID] : [TYPE (SW/TR)] : TÖMB ( UNIPROT ID ) -t tartalmaz
			if(! array_key_exists($this_biogridID, $db_biogrid_unip_long)) $db_biogrid_unip_long[$this_biogridID] = array( $this_type => array( $this_uniprotID ) );
			elseif(! array_key_exists($this_type, $db_biogrid_unip_long[$this_biogridID])) $db_biogrid_unip_long[$this_biogridID][$this_type] = array( $this_uniprotID );
			else $db_biogrid_unip_long[$this_biogridID][$this_type][] = $this_uniprotID;

			//$db_biogrid_unip_rev olyan tömb ami [UNIP_ID] : TÖMB ( BIOGRID ID ) -t tartalmaz
			if(! array_key_exists($this_uniprotID, $db_biogrid_unip_rev)) $db_biogrid_unip_rev[$this_uniprotID] = array($this_biogridID);
			else $db_biogrid_unip_rev[$this_uniprotID][] = $this_biogridID;

			if(! array_key_exists($this_uniprotID, $db_biogrid_unip_type)) $db_biogrid_unip_type[$this_uniprotID] = $db_biogrid_unip_type;

			$sor++;
		}
	}

	fclose($fajl_beolvas1b);
	print "2. kör: A BIOGRID IDENTIFIERS, beolvasva & <b>". $sor ."</b> elemet tartalmaz<BR>";

/* BIOGRID DB BEAOLVASÁSA */
/* 3. kör BIOGRID adatbázis építése - UniProt Protein iD alapján (UniProt KB oldaláros másolva) */	
	
	$fajl_tartalom = fread($fajl_beolvas1a, filesize($fajl1a));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);
	
	$sor = 0;
	$sor1 = 0;
	$db_biogrid = array();	
	$db_biogrid_names = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
			
		$sor++;	
			
		if ( empty($sor_tartalom) ) continue;
		else {
		
			$mezo = explode("\t",$sor_tartalom);
						
			//BioGRID csak physical interactionokat veszünk bele
			if(trim($mezo[4]) != "physical") continue;
			//BioGRID csak ha megyegyezik a keresett taxid-nk
			if(trim($mezo[7]) != $faj[$faj_nev]["taxid"]) continue;
			//BioGRID LoW Throughput?
			//if(trim($mezo[5]) != "Low Throughput") continue;

			//változó készítése
			$gen1 = trim($mezo[0]);
			$gen2 = trim($mezo[1]);

			//ha nincs uniprot id-jük akkor nem számít.
			if(! array_key_exists($gen1, $db_biogrid_unip) ) continue;
			if(! array_key_exists($gen2, $db_biogrid_unip) ) continue;

			$tovabbmegyunk = false;

			foreach ($db_biogrid_unip[$gen1] as $k => $unip1) {
				
				foreach ($db_biogrid_unip[$gen2] as $k2 => $unip2) {

					if(array_key_exists($unip1, $db_intact)){

						if(in_array($unip2, $db_intact[$unip1])) {

							// belehelyezzük a kapcsolatokat egy tömbbe, uniqosítva

							$feh1 = $unip1;
							$feh2 = $unip2;
			
							if(array_key_exists($feh1, $db_biogrid)) {
								if(!in_array($feh2, $db_biogrid[$feh1])) $db_biogrid[$feh1][] = $feh2;
							}
							else $db_biogrid[$feh1] = array($feh2);
							
							if(array_key_exists($feh2, $db_biogrid)) {
								if(!in_array($feh1, $db_biogrid[$feh2])) $db_biogrid[$feh2][] = $feh1;
							}
							else $db_biogrid[$feh2] = array($feh1);
							
							// nevezéktant készítünk hozzájuk							
							$nam1 = trim($mezo[2]);			
							$nam2 = trim($mezo[3]);
							
							if(!array_key_exists($feh1, $db_biogrid_names)) $db_biogrid_names[$feh1] = $nam1;
							if(!array_key_exists($feh2, $db_biogrid_names)) $db_biogrid_names[$feh2] = $nam2;

							if(!array_key_exists($feh1, $protLIST_lekeres_num)) $db_biogrid_names[$feh1]++;
							if(!array_key_exists($feh2, $protLIST_lekeres_num)) $db_biogrid_names[$feh2]++;

						}
					}
				}
			}	
			
			$sor1++;		
		}	
	}

	fclose($fajl_beolvas1a);
	print "3. kör: A BioGRiD adatbázis beolvasva <b>".count($db_biogrid, COUNT_RECURSIVE)."</b> elemet tartalmaz<BR>";

/* KAPCSOLATOK ÖSSZEVETÉSE & EREDMÉNYEK KÉSZÍTÉSE */
/* 4. KÖR - EREDMÉNYEK KÉSZÍTÉSE */

	//EREDMÉNY tömbök
	$eredmeny_full = array();
	$eredmeny_deg2 = array();
	$eredmeny_inside = array();

	//INTERACT tömbök
	$interact_full = array();
	$interact_deg2 = array();
	$interact_deg2_rev = array();
	$interact_inside = array();
	$interact_zero = array();
	$interact_zero_deg2 = array();

	//PROTEIN LIST
	$protLIST_deg2 = array();
	$protLIST_deg2_wLekeres = array();
	$protLIST_inside = array();

	$sor1 = 0; //inside kapcsolatok
	$sor2 = 0; //összes kapcsolat
	$kapcsolatok_szama = array();

	foreach($protLIST_lekeres as $naam => $id1) {

		if(array_key_exists($id1, $db_biogrid)) {
		
			foreach($db_biogrid[$id1] as $sid => $id2) {

				$row_id = $id1 . "_" . $id2;
				$row_id_reverse = $id2 . "_" . $id1;

				//duplikált nevek miatt lehet h mégegyszer ugyanaz előfordul --> SKIP (oda is & vissza is)
					if(array_key_exists($row_id, $eredmeny_full)) continue;
					if(array_key_exists($row_id_reverse, $eredmeny_full)) continue;		

	
				//INSIDE KAPCSOLATOK (ha ugye $id2 is benne van)

					if(in_array($id2, $protLIST_lekeres)) {

						//INTERACT INSIDE - INSIDE INTERAKCIÓ - CSAK 1x
							if(!array_key_exists($id1, $interact_inside)) $interact_inside[$id1] = array($id2);
							elseif (!in_array($id2, $interact_inside[$id1])) $interact_inside[$id1][] = $id2;

		 				//EREDMÉNYEK INSIDE - EGYSZERES EREDMÉNYHOZZÁADÁS
		 					if(!array_key_exists($row_id_reverse, $eredmeny_inside)) $eredmeny_inside[$row_id] = array( $db_biogrid_names[$id1], $id1, $db_biogrid_names[$id2], $id2);

						//FEHÉRJENEVEK INSIDE - CSAK 1x
							if(!in_array($id1, $protLIST_inside)) $protLIST_inside[] = $id1;
							if(!in_array($id2, $protLIST_inside)) $protLIST_inside[] = $id2;

						$sor2++;
					}

				//Kapcsolatok (ÖSSZES) száma ODA-VISSZA
					if(!array_key_exists($id1, $kapcsolatok_szama)) $kapcsolatok_szama[$id1] = 1;
					else $kapcsolatok_szama[$id1]++;

					if(!array_key_exists($id2, $kapcsolatok_szama)) $kapcsolatok_szama[$id2] = 1;
					else $kapcsolatok_szama[$id2]++;

				//INTERACT FULL - ÖSSZES INTERAKCIÓ - CSAK 1x
					if(!array_key_exists($id1, $interact_full)) $interact_full[$id1] = array($id2);
					elseif (!in_array($id2, $interact_full[$id1])) $interact_full[$id1][] = $id2;

				//EREDMÉNYEK FULL - EGYSZERES EREDMÉNYHOZZÁADÁS
					if(!array_key_exists($row_id_reverse, $eredmeny_full)) $eredmeny_full[$row_id] = array( $db_biogrid_names[$id1], $id1, $db_biogrid_names[$id2], $id2);

				$sor1++;
			}	
			
		}
		else {
			$kapcsolatok_szama[$id1] = 0;
			$interact_zero[] = $id1;
		}
	} 

	print "<H1>EREDMÉNYEK</H1>";
	
	//KIVÁLASZTJUK AKIKNEK CSAK 2 KAPCSOLATA VAN
	foreach ($kapcsolatok_szama as $id => $num) {	

		if($num < 2) continue;
		if(array_key_exists($id, $protLIST_lekeres_naam)) continue;
		$protLIST_deg2[] = $id;

	}

	//CSINÁLUNK CSAK NEKIK KAPCSOLATI HÁLÓT, illetve eredményt
	foreach ($interact_full as $id1 => $arr) {
		foreach ($arr as $n => $id2) {

			if(!in_array($id2, $protLIST_deg2) && !array_key_exists($id2, $protLIST_lekeres_naam) ) continue;

			if(!array_key_exists($id1, $interact_deg2)) $interact_deg2[$id1] = array($id2);
			elseif (!in_array(trim($id2), $interact_deg2[$id1])) $interact_deg2[$id1][] = $id2;

			if( !array_key_exists($id2, $interact_deg2_rev) ) $interact_deg2_rev[$id2] = array($id1);
			elseif ( !in_array(trim($id1), $interact_deg2_rev[$id2]) ) $interact_deg2_rev[$id2][] = $id1;

			$row_id = $id1 . "_" . $id2;
			$row_id_reverse = $id2 . "_" . $id1;
	 		if(!array_key_exists($row_id_reverse, $eredmeny_deg2)) $eredmeny_deg2[$row_id] = array( $db_biogrid_names[$id1], $id1, $db_biogrid_names[$id2], $id2);
			
			if(!in_array($id1, $protLIST_deg2_wLekeres)) $protLIST_deg2_wLekeres[] = $id1;
			if(!in_array($id2, $protLIST_deg2_wLekeres)) $protLIST_deg2_wLekeres[] = $id2;
		}
	}	

/* RESULT */

	$result_lekeres = array();
	foreach($protLIST_lekeres as $elemSZ => $id) $result_lekeres[] = array($id, $protLIST_lekeres_type[$id], $protLIST_lekeres_naam[$id][0], ( (array_key_exists($id, $db_biogrid_names)) ? $db_biogrid_names[$id] : $protLIST_lekeres_naam[$id][0]) );

	print KiirOldalra("0.) Lekérési lista (". count($protLIST_lekeres) .")", $result_lekeres, "uniprotID_list");
	print KiirOldalra("1.) Összes kapcsolat a Lista Proteinek <> Első Szomszédok (".count($eredmeny_full)."):", $eredmeny_full);
	print KiirOldalra("2a.) Belső kapcsolatok (". count($interact_inside) .")", $eredmeny_inside);

	//kapcsolat nélküli lista fehérjék hozzáadása

	foreach($protLIST_lekeres as $elemSZ => $id) {		
		if(!in_array($id, $protLIST_inside)) $eredmeny_inside[] = array($protLIST_lekeres_naam[$id][0], $id);
	}

	print KiirOldalra("2b.) Belső kapcsolatok (". count($interact_inside) ."), kiegészítve a kapcsolat nélküli lista fehérjékkel <B>CYTOSCAPE_INSIDE</B>", $eredmeny_inside, "interact_inside");

	print KiirOldalra("3a.) DEG2 - Min. két kapcsolattal rendelkező lista (".count($interact_deg2).")", $eredmeny_deg2);

	//kapcsolat nélküli lista fehérjék hozzáadása

	foreach ($protLIST_lekeres as $elemSZ => $id) {
		if(!in_array($id, $protLIST_deg2_wLekeres)) {
			$eredmeny_deg2[] = array($protLIST_lekeres_naam[$id][0], $id);
			$interact_zero_deg2[] = $id;
		}
	}

	print KiirOldalra("3a.) DEG2 - Min. két kapcsolattal rendelkező lista (".count($interact_deg2)."), kiegészítve a kapcsolat nélküli lista fehérjékkel <B>CYTOSCAPE_DEG2</B>", $eredmeny_deg2, "interact_deg2");

	// deg2 belső kapcsolatok hozzáadása
	
	foreach ($protLIST_deg2 as $num => $id1) {
		
		foreach($db_biogrid[$id1] as $sid => $id2) {

			if(! in_array($id2, $protLIST_deg2)) continue;

			if(!array_key_exists($id1, $interact_deg2)) $interact_deg2[$id1] = array($id2);
			elseif (!in_array(trim($id2), $interact_deg2[$id1])) $interact_deg2[$id1][] = $id2;

			$row_id = $id1 . "_" . $id2;
			$row_id_reverse = $id2 . "_" . $id1;
	 		if(!array_key_exists($row_id_reverse, $eredmeny_deg2)) $eredmeny_deg2[$row_id] = array( $db_biogrid_names[$id1], $id1, $db_biogrid_names[$id2], $id2);
		}

	}

	print KiirOldalra("3c.) DEG2 - Min. két kapcsolattal rendelkező lista (".count($interact_deg2)."), kiegészítve a kapcsolat nélküli lista fehérjékkel + ÖSSZES belső kapcsolattal <B>CYTOSCAPE_DEG2_ALL</B>", $eredmeny_deg2, "interact_deg2_all");

	print KiirOldalra("4a.) Összes - Nulla interakció: <b>".count($interact_zero)."</b> volt:", $interact_zero);
	print KiirOldalra("4b.) DEG2 - Nulla interakció: <b>".count($interact_zero_deg2)."</b> volt:", $interact_zero_deg2);

//GAME OVER
	print $time->End();
?>