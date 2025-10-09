<?php

/* (c) Dúl Zoltán 2013 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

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

$time = new TimR();

/* Kézzel öszeállított keresési lista behívása */
	
	$mappa = "source/"; //"_inparanoid/";
	$mappa2 = "lists/"; //"_inparanoid/";

	$fajl = array();
	$fajl["AT-SC"] = $mappa . "sqltable.A.thaliana-S.cerevisiae.txt";
	$fajl["AT-HS"] = $mappa . "sqltable.A.thaliana-H.sapiens.txt";
	$fajl["AT-SP"] = $mappa . "sqltable.A.thaliana-S.pombe.txt";
	$fajl["AT-DM"] = $mappa . "sqltable.A.thaliana-D.melanogaster.txt";
	$fajl["AT-CE"] = $mappa . "sqltable.A.thaliana-C.elegans.txt";
	$fajl["AT-DR"] = $mappa . "sqltable.A.thaliana-D.rerio.txt";
	$fajl["CE-DM"] = $mappa . "sqltable.C.elegans-D.melanogaster.txt";
	$fajl["CE-DR"] = $mappa . "sqltable.C.elegans-D.rerio.txt";
	$fajl["CE-HS"] = $mappa . "sqltable.C.elegans-H.sapiens.txt";
	$fajl["CE-SC"] = $mappa . "sqltable.C.elegans-S.cerevisiae.txt";
	$fajl["CE-SP"] = $mappa . "sqltable.C.elegans-S.pombe.txt";
	$fajl["DM-DR"] = $mappa . "sqltable.D.melanogaster-D.rerio.txt";
	$fajl["DM-HS"] = $mappa . "sqltable.D.melanogaster-H.sapiens.txt";
	$fajl["DM-SC"] = $mappa . "sqltable.D.melanogaster-S.cerevisiae.txt";
	$fajl["DM-SP"] = $mappa . "sqltable.D.melanogaster-S.pombe.txt";
	$fajl["DR-HS"] = $mappa . "sqltable.D.rerio-H.sapiens.txt";
	$fajl["DR-SC"] = $mappa . "sqltable.D.rerio-S.cerevisiae.txt";
	$fajl["DR-SP"] = $mappa . "sqltable.D.rerio-S.pombe.txt";
	$fajl["HS-SC"] = $mappa . "sqltable.H.sapiens-S.cerevisiae.txt";
	$fajl["HS-SP"] = $mappa . "sqltable.H.sapiens-S.pombe.txt";
	$fajl["SC-SP"] = $mappa . "sqltable.S.cerevisiae-S.pombe.txt";



/* függvény az egyes listák beolvasásához */

class Lekeres {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $return;
	public $list;
	public $f1;
	public $f2;
	private $f3 = "output/";
	public $volt = 0;
	public $nemvolt = array(); 
	public $groups = array();
	public $nincs = array(); 
	private $eredmeny;
	private $faj = array();
	private $kiir_fajl = "db_inparanoid_merged.csv";
	private $kiir_beolv = false;

	public function Lekeres($fajl) {

		$this->faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
		$this->faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
		$this->faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
		$this->faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");
		$this->faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");		
		$this->faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "6239");
		$this->faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "7955");

		foreach ($fajl as $key => $fajl_name) {

			$beolvasott = self::FajlBeolvas($fajl_name);

			$keyZ = explode("-", $key);
			$faj1 = $this->faj[strtolower( trim($keyZ[0]) )]["mid"];
			$faj2 = $this->faj[strtolower( trim($keyZ[1]) )]["mid"];

			self::LekerDB($fajl_name, $beolvasott, $faj1, $faj2);

		}

	}

	private function FajlBeolvas($fajl, $mire = "r") {

		$hiba = "";

		$fajl_beolvas = fopen($fajl, $mire);
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>". $fajl ."</b> fájlt hozzáadásra!";

		if($hiba != "") die($hiba);

		return $fajl_beolvas;
	}

	private function LekerDB($fajl, $beolv, $faj1, $faj2) {

		$fajl_tartalom = fread($beolv, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$groupping = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$mezo = explode("\t",$sor_tartalom);

				if(count($mezo) < 6) continue;

					$a = trim($mezo[2]); //species name
					$b = ( ( trim($mezo[3]) == "1.000") ? trim($mezo[5]) : trim($mezo[3]) ); //score
					$c = trim($mezo[4]); //uniprot id
					$d = trim($mezo[0]); //groupping number

					if(!array_key_exists($d, $groupping)) $groupping[$d] = array($a => array($c => $b));
					elseif(!array_key_exists($a, $groupping[$d])) $groupping[$d][$a] = array($c => $b);
					else $groupping[$d][$a][$c] = $b;
					// $groupping >> (1) groupping num >> (2) species name >> (3) uniprot id -- (4) score
			
				}	
		}

		$parok = array();
		$percentek = array();
		$faj1 = trim($faj1);

		foreach ($groupping as $group => $arri) {

			foreach ($groupping[$group][$faj1] as $unip => $percent) {

				foreach ($groupping[$group][$faj2] as $unip2 => $percent2) {

					if(!array_key_exists($unip, $parok)) $parok[$unip] = array($unip2);
					else $parok[$unip][] = $unip2;

					$percentek[$unip] = $percent;
					$percentek[$unip2] = $percent2;
					$this->groups[$unip] = $group;
					$this->groups[$unip2] = $group;
				
				}
			}	
		}

		$print_out = "";
		$sor = 0;

		foreach ($parok as $unip1 => $arri) {
			
			foreach ($arri as $num => $unip2) {

				$percent = $percentek[$unip1] * $percentek[$unip2];
				if($percent == 1) $percent = "1.000";
				if(strlen($percent) > 5) $percent = substr($percent, 0, 5);

				$group = "INP". str_pad( $this->groups[$unip1] , 4, "0", STR_PAD_LEFT);

				$sorom_1 = $faj1 . ";" . $unip1 . ";"; // Nr1 azonosító
				$sorom_2 = $faj2 . ";" . $unip2 . ";"; // Nr2 azonosító

				$sorom_vege = $percent . ";";
				$sorom_vege .= $group . ";";
				$sorom_vege .= "inParanoid";

				$sorom_oda = $sorom_1 . $sorom_2 . $sorom_vege;
				$sorom_vissza = $sorom_2 . $sorom_1 . $sorom_vege;

				$print_out .= $sorom_oda . "\n";
				$print_out .= $sorom_vissza . "\n";
				$sor++;

				if( $sor % 500) {
					self::Kiir($print_out);
					$print_out = "";
				}
			}
		}

		self::Kiir($print_out);

		return true;
	}

	private function Kiir($mitirjak){
		
		$hova = $this->f3 . $this->kiir_fajl;
		if(!$this->kiir_beolv) $this->kiir_beolv = self::FajlBeolvas($hova,"w+");

		fwrite($this->kiir_beolv, $mitirjak);

		return true;
	}

}

/* RESULT */

$lekeres = new Lekeres($fajl);

?>
<HTML>
<p>
	<H1 style="text-align: center;">inParanoid</H1>
</p>
</HTML>

<?php print $time->End(); ?>