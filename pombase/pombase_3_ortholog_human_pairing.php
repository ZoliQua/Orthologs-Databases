<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE 3 Ortholog Human FILE */
/* Includer File */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */
	
	$fajl1a = $f1 . "pombase_SP_to_SC_cleared.csv"; // tényleges fordítás mik léteznek a PomBaseben SP to HS kapcsolatok
	$fajl1b = $f1 . "pombase_SP_to_HS_cleared.csv"; // tényleges fordítás mik léteznek a PomBaseben SP to HS kapcsolatok
	$fajl2 = $f1 . "PomBase2UniProt.tsv"; // SP to uniprot
	$fajl3 = $f2 . "SC_to_uniprot_query_mapped.csv"; // SC to uniprot
	$fajl4 = $f1 . "HS_nevek_list.csv"; // SC to uniprot
	$fajl5a = $f3 . "db_pombase_sp_to_hs.csv"; // OUTPUT write! /1
	$fajl5b = $f3 . "db_pombase_sc_to_hs.csv"; // OUTPUT write! /2

	$fajl_beolvas1a = FajlBeolvas($fajl1a);
	$fajl_beolvas1b = FajlBeolvas($fajl1b);
	$fajl_beolvas2 = FajlBeolvas($fajl2);
	$fajl_beolvas3 = FajlBeolvas($fajl3);
	$fajl_beolvas4 = FajlBeolvas($fajl4);
	$fajl_beolvas5a = FajlBeolvas($fajl5a, "w+");
	$fajl_beolvas5b = FajlBeolvas($fajl5b, "w+");
	
/* BEOLVASÁS 1a & 1b */

// 1a
$fajl_tartalom = fread($fajl_beolvas1a, filesize($fajl1a));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$cerev = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);		
		if(!array_key_exists(trim($mezo[0]), $cerev)) $cerev[trim($mezo[0])] = array(trim($mezo[1]));
		else $cerev[trim($mezo[0])][] = trim($mezo[1]);

}

// 1b
$fajl_tartalom = fread($fajl_beolvas1b, filesize($fajl1b));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$human = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);		
		if(!array_key_exists(trim($mezo[1]), $human)) $human[trim($mezo[1])] = array(trim($mezo[0]));
		else $human[trim($mezo[1])][] = trim($mezo[0]);

}

/* BEOLVASAS 2 UNIPROTsn*/

	$SPuniprotIDs = FastBeolv($fajl2, $fajl_beolvas2);
	$SCuniprotIDs = FastBeolv($fajl3, $fajl_beolvas3, ";");
	$HSuniprotIDs = FastBeolv($fajl4, $fajl_beolvas4, ";", 2);

/* RESULT */

// pombe to human

$print_out = "";
$eredmeny = array();

print "CSV file<BR>\n";
print "S. pombe: name & UniProt iD - H. sapiens: name & UniProt iD - n/a - n/a - pombase<BR>\n";

$sor = 0;

foreach ($human as $human_iD => $arri) {

	foreach ($arri as $num => $pombe_iD) {

		if(! array_key_exists($pombe_iD, $SPuniprotIDs)) continue;
		if(! array_key_exists($human_iD, $HSuniprotIDs)) continue;

		foreach ($SPuniprotIDs[$pombe_iD] as $n1 => $unip1) {

			foreach ($HSuniprotIDs[$human_iD] as $n2 => $unip2) {

				$key = $unip1 . "_" . $unip2;
					
				if(! array_key_exists($key, $eredmeny)) $eredmeny[$key] = $unip1;
				else continue;

				$sorom = "";

				$sorom .= $faj["sp"]["mid"] . ";"; // SP neve
				$sorom .= $unip1 . ";"; // SP azonosító
				$sorom .= $faj["hs"]["mid"] . ";"; // HS neve
				$sorom .= $unip2 . ";"; // HS azonosító
				$sorom .= "n/a;";
				$sorom .= "n/a;";
				$sorom .= "pombase";

				$print_out .= $sorom . "\n";

				$sor++;

			}

		}
		
	}
	
}

fwrite($fajl_beolvas5a, $print_out);

print "<textarea cols=80 rows=20>\n";
print $print_out;
print "</textarea>\n<BR>";
print "Number of proteins: " .  $sor . "<BR>\n";

print "<BR><BR>\n";


// cerev to human - áttételes!

$print_out = "";
$eredmeny = array();

print "CSV file<BR>\n";
print "S. pombe: name & UniProt iD - S. cerevisiae: name & UniProt iD - n/a - n/a - pombase<BR>\n";

$sor = 0;

foreach ($human as $human_iD => $arri) {

	foreach ($arri as $num => $pombe_iD) {

		if(! array_key_exists($pombe_iD, $cerev)) continue;

		if(! array_key_exists($pombe_iD, $SPuniprotIDs)) continue;
		if(! array_key_exists($human_iD, $HSuniprotIDs)) continue;

		foreach ($cerev[$pombe_iD] as $n1 => $cerev_iD) {

			if(! array_key_exists($cerev_iD, $SCuniprotIDs)) continue;

			foreach ($SCuniprotIDs[$cerev_iD] as $n2 => $unip1) {

				foreach ($HSuniprotIDs[$human_iD] as $n3 => $unip2) {

					$key = $unip1 . "_" . $unip2;

					if(! array_key_exists($key, $eredmeny)) $eredmeny[$key] = $unip1;
					else continue;

					$sorom = "";

					$sorom .= $faj["sc"]["mid"] . ";"; // SC neve
					$sorom .= $unip1 . ";"; // SC azonosító
					$sorom .= $faj["hs"]["mid"] . ";"; // HS neve
					$sorom .= $unip2 . ";"; // HS azonosító
					$sorom .= "n/a;";
					$sorom .= "n/a;";
					$sorom .= "pombase";

					$print_out .= $sorom . "\n";

					$sor++;

				}

			}

		}
		
	}
	
}

fwrite($fajl_beolvas5b, $print_out);

print "<textarea cols=80 rows=20>\n";
print $print_out;
print "</textarea>\n<BR>";
print "Number of proteins: " .  $sor . "<BR>\n";

print $time->End();
?>