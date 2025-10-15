<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

// Lekérés osztály


class Lekeres {

	public $hiba = "";
	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $sorsz = 0;
	private $kiir_fajl = "";
	private $kiiras = false;
	private $kiiras_beolv = "";
	private $printelni = "";

	public function Lekeres($files) {

		$this->kiir_fajl = $files["output"];
		$entrez_ids = self::leker_lista($files["ensg"]);
		$leker_homologene = self::leker_db("mitocheck",$files["mitocheck"], $entrez_ids);

		return true;
	}

	private function leker_lista($fajl) {

			$fajl_beolvas = fopen($fajl,"r");
			if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl . "</b> fájlt hozzáadásra!";

			$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
			$ujsor = explode($this->szetszed1,$fajl_tartalom);
			if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
			
			$sor = 0;
			$mappings = array();
			
			foreach ($ujsor as $sor_id => $sor_tartalom) {
					
				if ( empty($sor_tartalom) ) continue;
				else {				
					$mezo = explode(";",$sor_tartalom);
					if(!array_key_exists(trim($mezo[0]), $mappings)) $mappings[trim($mezo[0])] = array( trim($mezo[1]) );
					elseif(!in_array(trim($mezo[1]), $mappings[trim($mezo[0])])) $mappings[trim($mezo[0])][] = trim($mezo[1]);
					$sor++;
				}	
			}
			
		return $mappings;
	}

	private function leker_db($type, $fajl, $fajl_homologene) {

			$hiba = "";
			$szetszed1 = "\n";
			$szetszed2 = "\r";

			$fajl_beolvas = fopen($fajl,"r");
			if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>" . $fajl . "</b> fájlt hozzáadásra!";

			$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
			$ujsor = explode($this->szetszed1,$fajl_tartalom);
			if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
			
			$sor = 0;
			
			foreach ($ujsor as $sor_id => $sor_tartalom) {
					
				if ( empty($sor_tartalom) ) continue;
				else {
				
					$mezo = explode("\t",$sor_tartalom);

					$azi1 = trim($mezo[0]);
					$azi2 = trim($mezo[1]);
					$azi3 = trim($mezo[2]);
					$more = trim($mezo[3]);

					if(array_key_exists($azi3, $fajl_homologene)) {

						foreach ($fajl_homologene[$azi3] as $n => $unip1) {

							$this_row = "H.sapiens" . ";". $unip1 .";". $azi3 . ";" . "MitoCheck List";
							$this->printelni .= $this_row . "\n";
							$sor++;

							if( ($sor % 500) == 0) self::Kiir();						
						}
					}

					else continue;
				}
			}	

			self::Kiir();
			$this->sorsz = $sor;		
		}

	private function Kiir(){

			if(!$this->kiiras) {
				$hiba = "";
				
				$this->kiiras_beolv = fopen($this->kiir_fajl,"w+");
				if(!$this->kiiras_beolv) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $this->kiir_fajl . "</b> fájlt hozzáadásra!";	
				if($hiba != "") die($hiba);

				$this->kiiras = true;
			}

			fwrite($this->kiiras_beolv, $this->printelni);
			$this->printelni = "";
			return true;
		}
}

/* Kézzel az összes fájl behívása */
	
	$f1 = "source/";
	$f2 = "mappings/";
	$f3 = "output/";
	$files = array();

	$files["mitocheck"] = $f1."mitocheck.txt";
	$files["ensg"] = $f2."ensemble_2_uniprot.csv";
	$files["output"] = $f3."sizemut_human.csv";

	$eredmeny = new Lekeres($files);

/* RESULT  */

$sor = 0;
$printelni = "";
print "<textarea>\n";
print "</textarea>\n<BR>";
print "# <B>".$eredmeny->sorsz."</B> keszult! :)";
?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
</head>
<body>
</body>
</html>