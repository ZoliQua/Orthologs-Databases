<?php

/* (c) Dúl Zoltán 2013 */
/* BIOGRID ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$fajl1a = "s.cerevisiae-jorgensen-final-list.csv";
	$fajl1b = "s.cerevisiae-moretto-final-list.csv";
	$fajl2 = "map-jorgensen-to-uniprot.csv";
	$fajl3 = "map-uniprot-to-entrez.csv";


class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $fajl_teljes;
	public $fajl_tomb;

	public function FajlBeolvas($fajl, $t) {

		$hiba = "";
		
		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$sor = 0;
		$lekeres_lista = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
		
			$sor++;				
			if ( empty($sor_tartalom) ) continue;
			else {			
				$mezo = explode(";",$sor_tartalom);
				if($t) {
					if(!array_key_exists(trim($mezo[0]), $lekeres_lista)) $lekeres_lista[trim($mezo[0])] = array(trim($mezo[1]));
					else $lekeres_lista[trim($mezo[0])][] = trim($mezo[1]);
				}
				else {
					$lekeres_lista[trim($mezo[0])] = array();
					foreach ($mezo as $key => $value) {
						if(! array_key_exists(trim($mezo[0]), $lekeres_lista)) $lekeres_lista[trim($mezo[0])] = array(trim($value));
						else $lekeres_lista[trim($mezo[0])][] = trim($value);
					}
				}
			}	
		}		
		$this->fajl_teljes = $fajl_tartalom;
		$this->fajl_tomb = $lekeres_lista;
	}

}	

$jorgensen = new FajlBeolvas($fajl1a, false);
$moretto = new FajlBeolvas($fajl1b, false);
$jorg2unip = new FajlBeolvas($fajl2, true);
$unip2entrez = new FajlBeolvas($fajl3, true);

$jorg = $jorgensen->fajl_tomb;
$mor = $moretto->fajl_tomb;
$j2u = $jorg2unip->fajl_tomb;
$u2e = $unip2entrez->fajl_tomb;

$list = array();
$unips = array();
$ents = array();
$ents_back = array();

foreach ($mor as $sgd => $tartalom_array) {

// első a SGD

	$return = $sgd . ";";

// második uniport id vagy NONE

	$h = "";
	$k = "";

	if(array_key_exists($sgd, $j2u)) {

		foreach ($j2u[$sgd] as $key => $unip) {

			$h .= $unip . ",";
			if(!array_key_exists($unip, $unips)) $unips[$unip] = $sgd;

// harmadik entrez vagy NONE

			if(array_key_exists($unip, $u2e)) {

				foreach ($u2e[$unip] as $key2 => $v) {

					if(strpos($k, $v) === false) $k .= "E".$v.",";
					if(!array_key_exists($v, $ents)) $ents[$v] = $sgd;

					if(!array_key_exists($v, $ents_back)) $ents_back[$v] = $sgd.",";
					elseif(strpos($ents_back[$v], $sgd) === false) $ents_back[$v] .= $sgd.",";

				}

			}
			else $k .= "NONE ";

		}

		$h = substr($h, 0, -1);
		$k = substr($k, 0, -1);

	}
	else $h = "NONE ";

	$return .= $h . ";";
	if($k == "") $return .= "NONE;";
	else $return .= $k . ";";

// [4] a normal nev, [5] moretto

	$return .= strtoupper($tartalom_array[1]) . ";";
	$return .= $tartalom_array[2] . ";";

// [6] jorgensen size/ploidity, [7] function

	if(array_key_exists($sgd, $jorg)) {
		$return .= $jorg[$sgd][2] . "-" . $jorg[$sgd][3] . ";";
		$return .= $jorg[$sgd][4] . ";";
	}
	else $return .= "n/a;n/a;";

// [8] type

	$return .= $tartalom_array[3] . "\n";
	$list[] = $return;
}

print "<textarea>\n";
foreach ($list as $key => $value) print $value;
print "</textarea>\n";

print "<textarea>\n";
$r = "\$unips_array = array(";
foreach ($unips as $k => $v) $r .= "\"".$k."\" => \"".$v."\",";
print substr($r, 0, -1) . ");";
print "</textarea>\n " . count($unips);

print "<textarea>\n";
$r = "\$ents_array = array(";
foreach ($ents as $k => $v) $r .= "\"".$k."\" => \"".$v."\",";
print substr($r, 0, -1) . ");";
print "</textarea>\n" . count($ents);

print "<textarea>\n";
foreach ($ents_back as $k => $v) print substr($v, 0, -1) . "\t" . $k . "\n";
foreach ($u2e as $key => $arr) {
	foreach ($arr as $k => $v) {
		if(array_key_exists($v, $ents)) continue;
		print $v . "\n";
	}
}
print "</textarea>\n" . count($ents_back) . "-". ( count($u2e, 1) - count($u2e));

?>