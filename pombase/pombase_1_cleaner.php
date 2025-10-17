<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE Cleander FILE */
/* Includer File */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */

	$fajl1 = $f1 . "pombase_SP_to_HS.txt";
	$fajl2 = $f1 . "pombase_SP_to_SC.txt";

	if(!isset($_GET["faj"])) $fajl = $fajl1;
	elseif($_GET["faj"] == "human") $fajl = $fajl1;
	elseif($_GET["faj"] == "cerev") $fajl = $fajl2;
	else $fajl = $fajl1;

	if($fajl == $fajl2) $fajl3 = $f1 . "pombase_SP_to_SC_cleared.csv";
	else $fajl3 = $f1 . "pombase_SP_to_HS_cleared.csv";
	
	$fajl_beolvas1 = FajlBeolvas($fajl);
	$fajl_beolvas3 = FajlBeolvas($fajl3,"w+");
	
/* BEOLVASÁS */

	$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

	$sor = 0;
	$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode("\t",$sor_tartalom);
		
		if(!array_key_exists(trim($mezo[0]), $pombe)) $pombe[trim($mezo[0])] = array();

		$sor++;
		
		$ORFs = explode("|",trim($mezo[1]));

		foreach ($ORFs as $num => $orf) {
			if(trim($orf) == "NONE") continue;
			if($fajl == $fajl2) $pombe[trim($mezo[0])][] = substr(trim($orf),0,7);
			else $pombe[trim($mezo[0])][] = trim($orf);
 		}

}

/* RESULT  */

$eredmeny = array();
$print_out = "";

print "<A HREF=\"?faj=cerev\" class=\"table\">S. CEREVISIAE</A> | ";
print "<A HREF=\"?faj=human\" class=\"table\">H. SAPIENS</A><BR><BR>\n";
print "CSV file<BR>\n";
if($fajl == $fajl2) print "S. pombe: sytematic iD (több x) - <B>S. cerevisiae</B>: ORF iD (1x)<BR>\n";
else print "S. pombe: sytematic iD (több x) - <B>H. sapiens</B>: regular Name (1x)<BR>\n";
print "<textarea rows=\"30\" cols=\"180\">\n";

$sor = 0;

foreach ($pombe as $sparc => $arr){

	foreach ($arr as $id => $orf) {
		$sor++;
		$print_out .= $sparc . ";" . $orf . "\n";
	}

}

print $print_out;
fwrite($fajl_beolvas3, $print_out);

print "</textarea>\n<BR>";
print "$sor sor pár volt . " . $time->End();

?>