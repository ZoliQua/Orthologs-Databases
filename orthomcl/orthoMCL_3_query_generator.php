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
	public $group;
	public $cc;
	private $kiir_fajl = "";
	private $kiiras = false;
	private $kiiras_beolv = "";
	private $printelni = "";

	public function Lekeres($files) {

		$this->kiir_fajl = $files["output"];

		$this->group = self::leker_lista($files["group"], true);

		$human = self::leker_lista($files["human"]);
		$drosi = self::leker_lista($files["drosi"]);
		$atsp = self::leker_lista($files["atsp"]);
		$yeast = self::leker_lista($files["yeast"]);
		$neuro = self::leker_lista($files["neuro"]);
		$dreri = self::leker_lista($files["dreri"]);
		$celeg = self::leker_lista($files["celeg"]);

		$leker_coorth = self::leker_db("coorth",$files["coorth"], $human, $atsp, $drosi, $yeast, $neuro, $dreri, $celeg);
		//inparalogok jelenleg nem kellenek!
		//$leker_coorth = self::leker_db("inpara",$files["inpara"], $human, $atsp, $drosi, $yeast);
		$leker_coorth = self::leker_db("orth",$files["orth"], $human, $atsp, $drosi, $yeast, $neuro, $dreri, $celeg);

		return true;

	}

	private function leker_lista($fajl, $t = false) {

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

					if(!$t){
						if(!array_key_exists(trim($mezo[0]), $mappings)) $mappings[trim($mezo[0])] = array( trim($mezo[1]) );
						elseif(!in_array(trim($mezo[1]), $mappings[trim($mezo[0])])) $mappings[trim($mezo[0])][] = trim($mezo[1]);
					}
					else {
						$azi = trim($mezo[0]);
						if(strpos($azi, "288c")) $azi = substr($azi, 12, 7);
						if(!array_key_exists($azi, $mappings)) $mappings[$azi] = trim($mezo[1]);
					}
					$sor++;
				}	
			}
			
		return $mappings;
	}

	private function leker_db($type, $fajl, $faj_human, $faj_atsp, $faj_drosi, $faj_yeast, $faj_neuro, $faj_dreri, $faj_celeg) {

			$hiba = "";
			$szetszed1 = "\n";
			$szetszed2 = "\r";

			$tha = "atha";
			$hsa = "hsap";
			$cer = "scer";
			$pom = "spom";
			$dro = "dmel";
			$ncr = "ncra";
			$dre = "drer";
			$cel = "cele";

			$fajok_nev = array($tha => "A.thaliana", $dro => "D.melanogaster", $hsa => "H.sapiens", $cer => "S.cerevisiae", $pom => "S.pombe", $ncr => "N.crassa", $cel => "C.elegans", $dre => "D.rerio");
			$fajok_cont = array($tha => $faj_atsp, $dro => $faj_drosi, $hsa => $faj_human, $cer => $faj_yeast, $pom => $faj_atsp, $ncr => $faj_neuro, $dre => $faj_dreri, $cel => $faj_celeg);

			$fajl_beolvas = fopen($fajl,"r");
			if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>" . $fajl . "</b> fájlt hozzáadásra!";

			$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
			$ujsor = explode($this->szetszed1,$fajl_tartalom);
			if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
			
			$sor = 0;
			$cc = 0;
			
			foreach ($ujsor as $sor_id => $sor_tartalom) {
					
				if ( empty($sor_tartalom) ) continue;
				else {
				
					$mezo = explode(";",$sor_tartalom);

					$faj1 = trim($mezo[0]);
					$azi1 = ( ($faj1 == $cer) ? substr(trim($mezo[1]), 12, 7) : trim($mezo[1]));
					$faj2 = trim($mezo[2]);
					$azi2 = ( ($faj2 == $cer) ? substr(trim($mezo[3]), 12, 7) : trim($mezo[3]));

					if(array_key_exists($azi1, $fajok_cont[$faj1]) && array_key_exists($azi2, $fajok_cont[$faj2])) {

						$group_id = "";
						$perc = str_pad( str_replace(",", ".", trim($mezo[4])), 5, "0", STR_PAD_RIGHT);

						if($this->group[$azi1] != $this->group[$azi2])  {
							$group_id = "Diff.: ". $this->group[$azi1] . " & " . $this->group[$azi2];
							$cc++;
						}
						else $group_id = $this->group[$azi1];

						foreach ($fajok_cont[$faj1][$azi1] as $n => $unip1) {

							foreach ($fajok_cont[$faj2][$azi2] as $n => $unip2) {

								// $this_row = $fajok_nev[$faj1] .";". $unip1 .";". $azi1 .";". $fajok_nev[$faj2] .";". $unip2 .";". $azi2 .";". $perc .";". $group_id .";". $type;
								$this_row = $fajok_nev[$faj1] .";". $unip1 .";". $fajok_nev[$faj2] .";". $unip2 .";". $perc .";". $group_id .";". "OrthoMCL";
								$this->printelni .= $this_row . "\n";
								$sor++;

								if( ($sor % 500) == 0) self::Kiir();
							}							
						}
					}
					else continue;
				}
			}	

			self::Kiir();
			$this->sorsz = $sor;
			$this->cc = $cc;	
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

	$files["group"] = $f1 . "groups_OrthoMCL-5_byProtein_OUTPUT.csv";
	$files["coorth"] = $f1 . "coorthologs_SELECTED_OUTPUT.csv";
	$files["inpara"] = $f1 . "inparalogs_SELECTED_OUTPUT.csv";
	$files["orth"] = $f1 . "orthologs_SELECTED_OUTPUT.csv";

	$files["human"] = $f2 . "ensemble_2_uniprot.csv";
	$files["drosi"] = $f2 . "flybase_2_uniprot.csv";
	$files["atsp"] = $f2 . "refseq_2_uniprot.csv";
	$files["yeast"] = $f2 . "yeast_2_uniprot.csv";
	$files["neuro"] = $f2 . "neurocrassa_2_uniprot.csv";
	$files["dreri"] = $f2 . "fish_2_uniprot.csv";
	$files["celeg"] = $f2 . "wormbase_2_uniprot.csv";


	$files["output"] = $f3 . "db_orthomcl.csv";

	$eredmeny = new Lekeres($files);

/* RESULT  */

$sor = 0;
$printelni = "";
print "<textarea>\n";
print "</textarea>\n<BR>";
print "# <B>".$eredmeny->sorsz."</B> keszult! :) ".$eredmeny->cc."";
?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
</head>
<body>

</body>
</html>