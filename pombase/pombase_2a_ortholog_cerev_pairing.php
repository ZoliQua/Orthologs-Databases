<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE 2 Ortholog Cerev FILE */
/* Includer File */

include_once("pombase__includer.php");
$time = new TimR();

/* Kézzel az összes fájl behívása */
	
	$fajl1a = $f1 . "SC_list_jorgensen.txt"; // jorgensen lista
	$fajl1b = $f1 . "SC_list_firstneighbour.txt"; // jorgensen első szomszédok
	$fajl2 = $f1 . "pombase_SP_to_SC_cleared.csv"; // pombase pombe to cerev clean lista

	//vari 1 hogy jorgensent vagy first használjuk
	if(!isset($_GET["mit"])) $fajl = $fajl1a;
	elseif($_GET["mit"] == "jorgensen") $fajl = $fajl1a;
	elseif($_GET["mit"] == "first") $fajl = $fajl1b;
	else $fajl = $fajl1a;

	//vari 2, hogy sp vagy sc legyen az első
	if(!isset($_GET["first"])) $first = "sc";
	elseif($_GET["first"] == "sc") $first = "sc";
	elseif($_GET["first"] == "sp") $first = "sp";
	else $first = "sc";

	if($fajl == $fajl1a) $mit = "Jorgensen";
	else $mit = "First Neighbour";

	$fajl3 = $f3 . "pombase_ortholog_" . strtoupper($first) . "_first_" . ( ($fajl == $fajl1a) ? "jorgensen" : "first" ) . "_list.csv";
	if($first == "sc") $fajl4 = $f3 . "pombase_ortholog_LIST_SP_" . ( ($fajl == $fajl1a) ? "jorgensen" : "first" ) . ".csv";
	
	$fajl_beolvas1 = FajlBeolvas($fajl);
	$fajl_beolvas2 = FajlBeolvas($fajl2,"r");
	$fajl_beolvas3 = FajlBeolvas($fajl3,"w+");

	if($first == "sc") $fajl_beolvas4 = FajlBeolvas($fajl4,"w+");

/* BEOLVASÁS 1 */

$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$ORFs = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {		
	if ( empty($sor_tartalom) ) continue;
	$ORFs[] = trim($sor_tartalom);
}
	
/* BEOLVASÁS 2 */

$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
$ujsor = explode($szetszed1,$fajl_tartalom);
if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

$sor = 0;
$pombe = array();

foreach ($ujsor as $sor_id => $sor_tartalom) {
		
	if ( empty($sor_tartalom) ) continue;
	
		$mezo = explode(";",$sor_tartalom);		
		if(!array_key_exists(trim($mezo[1]), $pombe)) $pombe[trim($mezo[1])] = array(trim($mezo[0]));
		else $pombe[trim($mezo[1])][] = trim($mezo[0]);

}

/* RESULT  */

$eredmeny = array();
$print_out = "";
$print_out_list = "";

print "SC FIRST: <A HREF=\"?mit=jorgensen&first=sc\" class=\"table\">CORE JORGENSEN</A> | ";
print "<A HREF=\"?mit=first&first=sc\" class=\"table\">FIRST NEIGHBOUR</A><BR><BR>\n";
print "SP FIRST <A HREF=\"?mit=jorgensen&first=sp\" class=\"table\">CORE JORGENSEN</A> | ";
print "<A HREF=\"?mit=first&first=sp\" class=\"table\">FIRST NEIGHBOUR</A><BR><BR>\n";
print "CSV file<BR>\n";
if($fajl == $fajl2) print "S. pombe: sytematic iD (több x) - S. cerevisiae: ORF iD (1x)<BR>\n";
else print "S. pombe: sytematic iD (több x) - H. sapiens: regular Name (1x)<BR>\n";

$sor = 0;
$sor_none = 0;
$pombe_egyedi = array();

print "<textarea cols=80 rows=20>\n";

if($first == "sc") {

	foreach ($ORFs as $num => $orf) {
		
		if ( array_key_exists( trim($orf), $pombe) ) {	

			$sor_out = $orf . ";";

			foreach ($pombe[(trim($orf))] as $num2 => $cerev){

				$sor_out .= $cerev . ",";

				if(! array_key_exists($cerev, $pombe_egyedi) ) $pombe_egyedi[$cerev] = 1;
				else $pombe_egyedi[$cerev]++;

				if(! in_array($cerev, $eredmeny) ) $eredmeny[] = $cerev;
				$sor++;
			}

			$print_out .= substr($sor_out, 0, -1) . ";\n";
		}

		else {

			$sor_none++;
			$print_out .= $orf . ";NONE;\n";

		}
	}

	if($first == "sc") {

		asort($eredmeny);

		foreach ($eredmeny as $n => $cerev) $print_out_list .= $cerev . "\n";
		fwrite($fajl_beolvas4, $print_out_list);
	}
}
else {

	foreach ($ORFs as $num => $orf) {

		if (array_key_exists(trim($orf), $pombe)) {	

			foreach ($pombe[(trim($orf))] as $num2 => $cerev){

				if(!array_key_exists($cerev, $eredmeny)) $eredmeny[$cerev] = array(trim($orf));
				elseif(!in_array(trim($orf), $eredmeny[$cerev])) $eredmeny[$cerev][] = trim($orf);

			}  

		}

	}

	foreach ($eredmeny as $cerev => $arr) {

		$sor_out = $cerev . ";";

		foreach($arr as $num2 => $orf) $sor_out .= $orf . " ";

		$print_out .= substr($sor_out, 0, -1) . ";" . count($arr) . "\n";
		$sor++;
	}

	$sor_none = "n/a";
	$pombe_egyedi = $pombe;
	
}

print $print_out;
fwrite($fajl_beolvas3, $print_out);

print "</textarea>\n<BR>";
print "$mit proteins: " .  count($ORFs) . "<BR>\n";
print "PomBase orthologs: " . $sor . "<BR>\n";
print "NoNe Orthologs: ". $sor_none . "<BR>\n";
print "Number of primary PomBase Orthologs: ". count($pombe_egyedi);
print "<BR><BR>";

print $time->End();
?>