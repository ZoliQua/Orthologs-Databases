<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE 2 Ortholog Cerev FILE */
/* Includer File */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */
	
	$fajl1 = $f1 . "pombase_SP_to_SC_cleared.csv"; // pombase pombe to cerev clean lista
	$fajl2 = $f1 . "PomBase2UniProt.tsv"; // SP to uniprot
	$fajl3 = $f2 . "SC_to_uniprot_query_mapped.csv"; // SC to uniprot
	$fajl4 = $f3 . "db_pombase_sp_to_sc.csv"; // OUTPUT write!
	
	$fajl_beolvas1 = FajlBeolvas($fajl1);
	$fajl_beolvas2 = FajlBeolvas($fajl2);
	$fajl_beolvas3 = FajlBeolvas($fajl3);

	$fajl_beolvas4 = FajlBeolvas($fajl4,"w+");
	
/* BEOLVASÁS 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);		
		if(!array_key_exists(trim($mezo[1]), $pombe)) $pombe[trim($mezo[1])] = array(trim($mezo[0]));
		else $pombe[trim($mezo[1])][] = trim($mezo[0]);

}

/* BEOLVASAS 2 UNIPROTS & NAMES */

	$SPuniprotIDs = FastBeolv($fajl2, $fajl_beolvas2);
	$SCuniprotIDs = FastBeolv($fajl3, $fajl_beolvas3, ";");

/* RESULT  */

$print_out = "";

print "CSV file<BR>\n";
print "S. pombe: name & UniProt iD - S. cerevisiae: name & UniProt iD - n/a - n/a - pombase<BR>\n";

$sor = 0;

foreach ($pombe as $cerev_iD => $arri) {

	foreach ($arri as $num => $pombe_iD) {

		if(! array_key_exists($pombe_iD, $SPuniprotIDs)) continue;
		if(! array_key_exists($cerev_iD, $SCuniprotIDs)) continue;

		foreach ($SPuniprotIDs[$pombe_iD] as $n1 => $unip1) {

			foreach ($SCuniprotIDs[$cerev_iD] as $n2 => $unip2) {

				$sorom = "";

				$sorom .= $faj["sp"]["mid"] . ";"; // SP neve
				$sorom .= $unip1 . ";"; // SP azonosító
				$sorom .= $faj["sc"]["mid"] . ";"; // SC neve
				$sorom .= $unip2 . ";"; // SC azonosító
				$sorom .= "n/a;";
				$sorom .= "n/a;";
				$sorom .= "pombase";

				$print_out .= $sorom . "\n";

				$sor++;

			}

		}
		
	}
	
}

fwrite($fajl_beolvas4, $print_out);

print "<textarea cols=80 rows=20>\n";
print $print_out;
print "</textarea>\n<BR>";
print "Number of proteins: " .  $sor . "<BR>\n";

print $time->End();
?>