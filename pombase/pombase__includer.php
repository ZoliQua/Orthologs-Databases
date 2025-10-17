<?php

/* (c) Dúl Zoltán 2014 */
/* POMBASE includer FILE */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Basic vairables declaration */

	$faj = array();
	$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
	$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
	$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
	$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");
	$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");

	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";
	
	$szetszed1 = "\n";
	$szetszed2 = "\t";

/* Running TIME */

class TimR {

	private $time_start_micro = 0;
	private $time_start_date = "";
	private $time_end = 0;

	public function TimR() {

		$this->time_start_micro = microtime(true);
		$this->time_start_date = date("Y.m.d H:i:s");

	}

	public function End() {

		$this->time_end = microtime(true);
		$exection_time = $this->time_end - $this->time_start_micro;

		return self::ExactTime($exection_time);
	}

	private function ExactTime($exection_time) {

		$hours = (int) ($exection_time / 3600);
		$minutes = ( (int) ($exection_time / 60) ) - ($hours * 60);
		$seconds = $exection_time - ( ( $hours * 3600 ) + ( $minutes * 60 ) );

		$txt = "<BR>\n";
		$txt .= "<P>Execution time is: ";
		$txt .= "<B>" . $hours . "</B> hours <B>" . $minutes . "</B> minutes and <B>" . substr($seconds, 0, 5) . "</B> seconds. [" . $exection_time . "]<BR>\n";
		$txt .= "Start Time: <B>" . $this->time_start_date . "</B><BR>\n";
		$txt .= "End Time: <B>" . date("Y.m.d H:i:s") . "</B><BR><BR>\n";
		$txt .= "QUERY END</P>";

		return $txt;
	}
}

function FajlBeolvas($fajl, $mire = "r") {

	$hiba = "";

	$fajl_beolvas = fopen($fajl, $mire);
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>". $fajl ."</b> fájlt hozzáadásra!";

	if($hiba != "") die($hiba);

	return $fajl_beolvas;
}

function FastBeolv($fajl, $fajl_beolvas, $separator = "\t", $numehro = 1) {

	$szetszed1 = "\n";
	$szetszed2 = "\t";

	$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
	$ujsor = explode($szetszed1,$fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode("\r",$fajl_tartalom);

	$return_array = array();

	foreach ($ujsor as $sor_id => $sor_tartalom) {	

		if ( empty($sor_tartalom) ) continue;

		$mezo = explode($separator, $sor_tartalom);

		$orf = trim($mezo[0]);
		$masodik = trim($mezo[$numehro]);

		if( ! array_key_exists($orf, $return_array) ) $return_array[$orf] = array($masodik);
		elseif(! in_array($masodik, $return_array[$orf] )) $return_array[$orf][] = $masodik;

	}

	return $return_array;

}

?><style type="text/css">
body {
	color: #111111;
	font-size: 16px;
	font-family: Courier, Times, serif;
}

p {
	color: #444444;
}

</style>