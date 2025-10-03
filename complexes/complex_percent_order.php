<HTML><?php

/* (c) Zoltán Dul 2015 */
/* Complexes Hanlder */
/* File (1) initialiser */

include_once("include_general.php");

/* Kézzel az összes fájl behívása */

	$fajl1Spom = $f1 . "Complex_annotation.v51.tsv";
	$fajl1Scer = $f1 . "go_protein_complex_slim.tab.txt";
	$fajl1Human = $f1 . "GO_HumanComplexes_OUTPUT.tsv";
	$fajl1Drosi = $f1 . "GO_DrosphilaComplexes_OUTPUT.tsv";
	$fajl1Arab = $f1 . "GO_Complexes_AT_OUTPUT.tsv";
	$fajl2SpomList = $f1 . "sizemutant_Spombe.csv";
	$fajl2ScerList = $f1 . "sizemutant_Scerev.csv";
	$fajl2HumanList = $f1 . "sizemutant_Human.csv";
	$fajl2DrosiList = $f1 . "sizemutant_Drosophila.csv";
	$fajl2ArabList = $f1 . "sizemutant_Arabidopsis.csv";
	$fajl3SpomOUT = $f3 . "Spombe_ComplexesOrder_OUTPUT.tsv";
	$fajl3ScerOUT = $f3 . "Scerev_ComplexesOrder_OUTPUT.tsv";
	$fajl3HumanOUT = $f3 . "Human_ComplexesOrder_OUTPUT.tsv";
	$fajl3DrosiOUT = $f3 . "Drosophila_ComplexesOrder_OUTPUT.tsv";
	$fajl3ArabOUT = $f3 . "Arabidopsis_ComplexesOrder_OUTPUT.tsv";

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
	$voltComplexes = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {

		$sor++;

		if ( empty($sor_tartalom) ) continue;
		
		if(! $how ) $mezo = explode(";",$sor_tartalom);
		else $mezo = explode("\t",$sor_tartalom);

		if(! $how ) $ReturnValues[trim($mezo[0])] = strtoupper(trim($mezo[1]));

		else {

			if($how == "sc") {

				$complex_name = trim( str_replace("Component: ", "", trim($mezo[0]) ) );
				$complex_name = explode("/", $complex_name);

				$lastMember = count($complex_name) - 1;
				$complex_name_include = "GO:" . str_pad( $complex_name[$lastMember], 7, "0", STR_PAD_LEFT) . "_";

				for ($i=0; $i < count($complex_name); $i++) {
					if($i == $lastMember) break; 
					$complex_name_include .= $complex_name[$i]."/";
				}

				$complex_name_include = substr($complex_name_include, 0, -1);

				$complex_name =  $complex_name_include;
				$complex_members = explode("/|",trim($mezo[1]));

				$ReturnValues[$complex_name] = array();

				foreach ($complex_members as $k => $v) {
					$complex_member_ids = explode("/", substr($v, 1) );
					$ReturnValues[$complex_name][] = strtoupper($complex_member_ids[1]);
					$regularNames[strtoupper($complex_member_ids[1])] = strtoupper($complex_member_ids[0]);
				}
			}

			elseif($how == "sp") {

				if($sor == 1) continue;

				$complex_name = trim($mezo[0]) . "_" . trim($mezo[1]);

				if(! array_key_exists($complex_name, $ReturnValues)) $ReturnValues[$complex_name] = array();

				$ReturnValues[$complex_name][] = strtoupper(trim($mezo[2]));
				$regularNames[strtoupper(trim($mezo[2]))] = strtoupper(trim($mezo[3]));
			}

			elseif($how == "hs" OR $how == "dm" OR $how == "at") {

				$complex_name = trim($mezo[2]) . " " . trim($mezo[3]);

				if(! in_array($complex_name, $voltComplexes)) {

						$voltComplexes[] = $complex_name;

				// if(! array_key_exists($complex_name, $ReturnValues))

						 $ReturnValues[$complex_name] = array();
				}

				$ReturnValues[$complex_name][] = strtoupper(trim($mezo[0]));
				$regularNames[strtoupper(trim($mezo[0]))] = strtoupper(trim($mezo[1]));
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

	$Complexes = array();
	$PrintThisOut = "";

	$source = FileRead($fajl_source, $type);
	$list = FileRead($fajl_list);


	foreach ($list as $uniprot => $queryID) {

		foreach ($source as $groupName => $groupMembers) {

			if(in_array($queryID, $groupMembers)) {
				if(!array_key_exists($groupName, $Complexes)) $Complexes[$groupName] = array();
				$Complexes[$groupName][] = $queryID;

				print $queryID . "<BR>";
			}

		}		

	}

	asort($Complexes);

	//$PrintThisOut .= "$type\n";

	foreach ($source as $groupName => $groupMembers) {

		$isSizemutant = ( ( array_key_exists($groupName, $Complexes) ) ? true : false );

		$PrintThisOut .= $groupName . "\t" . count($groupMembers) . "\t";
		$PrintThisOut .= ( ($isSizemutant) ? count($Complexes[$groupName]) : 0 ) . "\t";
		$PrintThisOut .= ( ($isSizemutant) ? number_format( (count($Complexes[$groupName]) / count($groupMembers)), 2, ",", "" ) : 0 ) . "\t";
		$PrintThisOut .= "\n";

	}


	FileWrite($fajl_output, $PrintThisOut);

	// print "<strong>" . $type . "</strong><BR>";
	// print nl2br($PrintThisOut);
	// print "<BR><BR>";

}

//ComplexDB($fajl1Scer, $fajl2ScerList, $fajl3ScerOUT, "sc" );
//ComplexDB($fajl1Spom, $fajl2SpomList, $fajl3SpomOUT, "sp" );
//ComplexDB($fajl1Human, $fajl2HumanList, $fajl3HumanOUT, "hs" );
//ComplexDB($fajl1Drosi, $fajl2DrosiList, $fajl3DrosiOUT, "dm" );
ComplexDB($fajl1Arab, $fajl2ArabList, $fajl3ArabOUT, "at" );

print $time->End();

?></html>