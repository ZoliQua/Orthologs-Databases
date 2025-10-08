<?php

/* 
* 
* NCBI HomoloGene Databasa Handler
* http://www.ncbi.nlm.nih.gov/homologene
*
* File
* Database Species Selector
*
* Zoltan Dul (c) 2015, GNU GPL v2
*
*/

/* PHP settings */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title>NCBI HomoloGene - Species Selector (1)</title>
</head>
<body>
<?php

/* Source File */

	$SourceFile = "homologene.data.txt";
	$SourceFile_TaxID = "taxid_taxname.txt";

/* File read start */
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$folder1 = "source/";
	$folder2 = "output/";
	$folder3 = "mappings/";

	$fajl1a = $folder1 . $SourceFile;
	$fajl1b = $folder1 . $SourceFile_TaxID;
	$fajl2 = $folder1 . str_replace(".txt", "_Processed.csv", $SourceFile);
	$fajl3 = $folder3 . "homologene_entrez2uniprot.txt";
	
	$fajl_beolvas1a = fopen($fajl1a,"r");
	if(!$fajl_beolvas1a) $hiba .= "Nem tudtam beolvasni a 1a. <b>" . $fajl1a . "</b> fájlt hozzáadásra!";

	$fajl_beolvas1b = fopen($fajl1b,"r");
	if(!$fajl_beolvas1b) $hiba .= "Nem tudtam beolvasni a 1b. <b>" . $fajl1b . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 2. <b>" . $fajl2 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"w+");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a 3. <b>" . $fajl3 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);
	
/* Processing file */

	$fajl_tartalom = fread($fajl_beolvas1a, filesize($fajl1a));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	$fajl_tartalom1b = fread($fajl_beolvas1b, filesize($fajl1b));
	$sorok = explode($szetszed1,$fajl_tartalom1b);
	if(count($sorok) < 3 ) $sorok = explode($szetszed2,$fajl_tartalom1b);

	$taxIDs = array();

	foreach ($sorok as $sor_id => $sor_tartalom) {

		if(empty($sor_tartalom)) continue;

		$mezo = explode("\t", $sor_tartalom);
		$taxIDs[trim($mezo[0])] = substr(trim($mezo[1]), 0, 1) . "." . substr(trim($mezo[1]), (strrpos(trim($mezo[1]), " ") + 1));

	}

	// print_r($taxIDs);

	$orig_sor = count($ujsor);

/* Processed species */

	$fajok_default = array(
		9606 => "H.sapiens",
		3702 => "A.thaliana",
		4932 => "S.cerevisiae",
		4896 => "S.pombe",
		7227 => "D.melanogaster",
		7955 => "D.rerio",
		6239 => "C.elegans",
		5141 => "N.crassa"
		);

	if(!isset($_GET["taxid"])) $fajok = $fajok_default;
	else {

		$fajok = array();
		$fajIDs = explode(",", $_GET["taxid"]);

		foreach ($fajIDs as $num => $fajID) {
			if(array_key_exists($fajID, $taxIDs)) $fajok[$fajID] = $taxIDs[$fajID];
		}

		if(count($fajok) == 0) $fajok = $fajok_default;

	}

	print "<H1>HomoloGene Parser</H1>";
	print "Currently contains: <strong>".implode(", ", $fajok)."</strong><BR><BR>";

/* RESULT  */

$sor = 0;
$ListOfIDs = array();
$groupping = array();
$parok = array();
$printelni = "";

foreach ($ujsor as $sor_id => $sor_tartalom) {

	if ( empty($sor_tartalom) ) continue;
	
	$mezo = explode("\t",$sor_tartalom);	
	if(count($mezo) < 6) continue;

	$a = ( (int) trim($mezo[1]) ); //species name
	if(!array_key_exists($a, $fajok)) continue;

	$a = $fajok[$a];
	$b = trim($mezo[2]); // entrez gene id
	$c = trim($mezo[3]); // regular name
	$d = trim($mezo[5]); // refseq id
	$e = trim($mezo[0]); // groupping number

	if(!array_key_exists($e, $groupping)) $groupping[$e] = array($a => array($b => $c));
	elseif(!array_key_exists($a, $groupping[$e])) $groupping[$e][$a] = array($b => $c);
	else $groupping[$e][$a][$b] = $c;

	// $groupping >> (1) groupping num >> (2) species name >> (3) entrez gene id -- (4) regular name

	$ListOfIDs[] = $b;
			
}

/* Printing Out All Entrez IDs to a mapping file */

$sor = 0;
$printelni = "";

foreach ($ListOfIDs as $num => $v) {

	$printelni .= $v . "\n";

	if( ($sor % 500) == 0){

		fwrite($fajl_beolvas3, $printelni);
		$printelni = "";

	}

	$sor++;	
}

fwrite($fajl_beolvas3, $printelni);

print "<textarea rows=\"30\" cols=\"90\">\n";

/* Printing Out All DB Query information */

$sor = 0;
$printelni = "";

foreach ($groupping as $group => $arri) {

	foreach ($arri as $faj1 => $proteins1) {

		foreach ($proteins1 as $gene1 => $regular1) {

			foreach ($groupping[$group] as $faj2 => $proteins2 ) {
				
				if($faj1 == $faj2) continue;

				foreach ($proteins2 as $gene2 => $regular2) {
						
					if(array_key_exists($gene2, $parok)) {
						if(in_array($gene1, $parok[$gene2])) continue;
					}

					if(!array_key_exists($gene1, $parok)) $parok[$gene1] = array($gene2);
					else $parok[$gene1][] = $gene2;

					$this_row = $faj1 .";". $gene1 .";". $regular1 .";". $faj2 .";". $gene2 .";". $regular2 .";HG".  str_pad( $group , 7, "0", STR_PAD_LEFT) ."\n";

					print $this_row;
					$printelni .= $this_row;

					if( ($sor % 500) == 0){

						fwrite($fajl_beolvas2, $printelni);
						$printelni = "";

					}

					$sor++;
				}
			}				
		}
	}	
}

fwrite($fajl_beolvas2, $printelni);

print "</textarea>\n<BR><BR>";

print "Mapping entrez IDs have been printed to <B>" . $fajl2 ."</B>!<BR>\n";
print "HomoloGene DB data have been printed to <B>" . $fajl3 ."</B>!<BR><BR>\n";
print "Printed <B>$sor</B> rows :)";

?><BR><BR>
<I>Use <B>NCBI HomoloGene</B> query as</I><BR><BR>
<PRE>
For: H.sapiens, A.thaliana, S.cerevisiae, S.pombe, D.melanogaster<BR>
<?php print basename(__FILE__); ?>?taxid=9606,3702,4932,4896,7227 <a href="<?php print basename(__FILE__); ?>?taxid=9606,3702,4932,4896,7227">LINK</a><BR><BR>
<?php
	
	foreach ($taxIDs as $ID => $name) print "taxname: " . $name . ",\t\t taxid: " . $ID . "<BR>\n";

?>
</PRE>
</body>
</html>