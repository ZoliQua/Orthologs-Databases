<HTML><?php

/* (c) Zoltán Dul 2015 */
/* Complexes Hanlder */
/* File (1) initialiser */

include_once("include_general.php");

/* Kézzel az összes fájl behívása */

	$fajl1HumanAll = $f1 . "gene_association.sc.txt";
	$fajl1HumanComp = $f1 . "go_human_complexes.txt";
	$fajl1HumanOUT = $f1 . "GO_Complexes_SC_OUTPUT.tsv";

	$GOAssociations = array();

function FileRead($fajl, $how = false) {

	global $GOAssociations;

	$szetszed1 = "\n";
	$szetszed2 = "\r";
	$hiba = "";

	$fajl_beolvas = fopen($fajl, "r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a $how - <b>" . $fajl . "</b> fájlt hozzáadásra!";

	$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2,$fajl_tartalom);

	if($hiba != "") die($hiba);

	/* RESULT  */

	$sor = 0;
	$ReturnValues = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;

		if ( empty($sor_tartalom) ) continue;
		
		if(! $how ) {

			$mezo = array();
			$mezo[] = substr($sor_tartalom, 0, 10);
			$mezo[] = trim(substr($sor_tartalom, 11));

		}
		else $mezo = explode("\t",$sor_tartalom);

		if(! $how ) $ReturnValues[trim($mezo[0])] = trim($mezo[1]);

		else {

			$complex_name = trim($mezo[2]);

			if(! array_key_exists($complex_name, $GOAssociations)) continue;
			$ReturnValues[] = trim($mezo[0]) . "\t" . trim($mezo[1]) . "\t" . trim($mezo[2]) . "\t" . $GOAssociations[$complex_name]; 
		}

	}

	return $ReturnValues;
}

function FileWrite($fajl, $PrintThisOut) {

	$hiba = "";

	$fajl_beolvas = fopen($fajl,"w");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni írásra a <b>" . $fajl. "</b> fájlt hozzáadásra!";

	if($hiba != "") die($hiba);

	fwrite($fajl_beolvas, $PrintThisOut);
	fclose($fajl_beolvas);
}

function ComplexDB($fajl_source, $fajl_complex, $fajl_output, $type) {

	global $GOAssociations;

	$PrintThisOut = "";

	$GOAssociations = FileRead($fajl_complex);
	$output = FileRead($fajl_source, $type);

	foreach ($output as $numero => $lineContent) {

		$PrintThisOut .= $lineContent;
		$PrintThisOut .= "\n";

	}

	FileWrite($fajl_output, $PrintThisOut);

}

ComplexDB($fajl1HumanAll, $fajl1HumanComp, $fajl1HumanOUT, "hs" );

print $time->End();

?></html>