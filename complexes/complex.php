<HTML><?php

/* (c) Zoltán Dul 2015 */
/* Complexes Hanlder */
/* File (1) initialiser */


error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel az összes fájl behívása */

	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";

	$fajl1Spom = $f1 . "Complex_annotation.v51.tsv";
	$fajl1Scer = $f1 . "go_protein_complex_slim.tab.txt";
	$fajl2SpomList = $f1 . "Spombe_List.tsv";
	$fajl2ScerList = $f1 . "Scerev_List.tsv";
	$fajl3SpomOUT = $f3 . "Spombe_Complexes_OUTPUT.tsv";
	$fajl3ScerOUT = $f3 . "Scerev_Complexes_OUTPUT.tsv";

	$regularNames = array();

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
	$ReturnValues = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;

		if ( empty($sor_tartalom) ) continue;
		$mezo = explode("\t",$sor_tartalom);

		if(! $how ) $ReturnValues[trim($mezo[0])] = strtoupper(trim($mezo[1]));

		else {

			if($how == "sc") {

				$complex_name = str_replace("Component: ", "", trim($mezo[0]));
				$complex_members = explode("/|",trim($mezo[1]));

				$ReturnValues[$complex_name] = array();

				foreach ($complex_members as $k => $v) {
					$complex_member_ids = explode("/", substr($v, 1) );
					$ReturnValues[$complex_name][] = strtoupper($complex_member_ids[1]);
					$regularNames[strtoupper($complex_member_ids[1])] = strtoupper($complex_member_ids[0]);
				}
			}

			elseif($how == "sp") {

				$complex_name = trim($mezo[0]) . "_" . trim($mezo[1]);

				if(! array_key_exists($complex_name, $ReturnValues)) $ReturnValues[$complex_name] = array();

				$ReturnValues[$complex_name][] = strtoupper(trim($mezo[2]));

				$regularNames[strtoupper(trim($mezo[2]))] = strtoupper(trim($mezo[3]));
			}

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

function ComplexDB($fajl_source, $fajl_list, $fajl_output, $type) {

	global $regularNames;

	$foundComplexes = array();
	$PrintThisOut = "";

	$source = FileRead($fajl_source, $type);
	$list = FileRead($fajl_list);


	foreach ($list as $uniprot => $queryID) {

		foreach ($source as $groupName => $groupMembers) {

			if(in_array($queryID, $groupMembers)) {
				if(!array_key_exists($groupName, $foundComplexes)) $foundComplexes[$groupName] = array();
				$foundComplexes[$groupName][] = $queryID;
			}

		}		

	}

	asort($foundComplexes);

	foreach ($foundComplexes as $groupName => $members) {

		/*

		foreach ($members as $num => $member) {
			$PrintThisOut .= $groupName . "\t" . $regularNames[$member] . "\t" . $member . "\n";
		}

		*/

		foreach ($source[$groupName] as $num => $member) {
			$PrintThisOut .= $groupName . "\t" . $regularNames[$member] . "\t" . $member . "\t" . ( (in_array($member, $members)) ? "list_protein" : "none") . "\n";
		}

		

	}

	FileWrite($fajl_output, $PrintThisOut);

	print "<strong>" . $type . "</strong><BR>";
	print nl2br($PrintThisOut);
	print "<BR><BR>";
}

ComplexDB($fajl1Scer, $fajl2ScerList, $fajl3ScerOUT, "sc" );
ComplexDB($fajl1Spom, $fajl2SpomList, $fajl3SpomOUT, "sp" );

?></html>