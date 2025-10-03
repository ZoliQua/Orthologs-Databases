<HTML><?php

/* (c) Zoltán Dul 2015 */
/* Complexes Hanlder */
/* File (1) initialiser */

include_once("include_general.php");

/* Kézzel az összes fájl behívása */

	$fajl1_soruce = $f1 . "protein_complexes_summary.csv";
	$fajl3_output = $f3 . "protein_complexes_summary_OUTPUT.tsv";

function FileRead($fajl, $how = false) {

	global $regularNames;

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
	$Complexes = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;

		if ( empty($sor_tartalom) ) continue;
		
		if(! $how ) $mezo = explode(";",$sor_tartalom);
		else $mezo = explode("\t",$sor_tartalom);

		$complex_id_contents = explode(" ", $mezo[0]);

		$complex_id = $complex_id_contents[0];
		$complex_name =  str_replace($complex_id_contents[0] . " ", "", $mezo[0]);

		$complex_members = trim($mezo[1]);
		$complex_mutants = trim($mezo[2]);

		$complex_species = trim($mezo[3]);

		if(! array_key_exists($complex_id, $Complexes)) $Complexes[$complex_id] = array($complex_species => array("members" => $complex_members, "mutants" => $complex_mutants), "name" => $complex_name );
		else $Complexes[$complex_id][$complex_species] = array("members" => $complex_members, "mutants" => $complex_mutants);

	}

	return $Complexes;
}

function FileWrite($fajl, $PrintThisOut) {

	$hiba = "";

	$fajl_beolvas = fopen($fajl,"w");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni írásra a <b>" . $fajl. "</b> fájlt hozzáadásra!";

	if($hiba != "") die($hiba);

	fwrite($fajl_beolvas, $PrintThisOut);
	fclose($fajl_beolvas);
}

function ComplexDB($fajl_source, $fajl_output) {

	$PrintThisOut = "";

	$complexes = FileRead($fajl_source);
	$species = array("AT","DM","HS","SC","SP");

	foreach ($complexes as $complexID => $infoArray) {

		$PrintThisOut .= $complexID . "\t" . $infoArray["name"] . "\t";
		$spec_count = 0;
		$mutant_count = 0;

		foreach ($species as $key => $spec) {
			$PrintThisOut .= ( (array_key_exists($spec, $infoArray)) ? $infoArray[$spec]["members"] . "\t" . $infoArray[$spec]["mutants"] . "\t" : "0\t0\t" );

			if(array_key_exists($spec, $infoArray)) {
				$spec_count++;
				if($infoArray[$spec]["mutants"] > 0) $mutant_count++;
			}
		}

		$PrintThisOut .= $spec_count . "\t" . $mutant_count . "\n";		

	}

	FileWrite($fajl_output, $PrintThisOut);

}

ComplexDB($fajl1_soruce, $fajl3_output );

print $time->End();

?></html>