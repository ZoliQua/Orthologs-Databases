<?php

/* (c) Dúl Zoltán 2013 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$mappa = "source/"; //"_inparanoid/";
	$mappa2 = "lists/"; //"_inparanoid/";

	$fajl01 = $mappa2 . "SC_unip_list3.txt";
	$fajl02 = $mappa2 . "SP_unip_list3.txt";
	$fajl03 = $mappa2 . "HS_unip_list3.txt";
	$fajl04 = $mappa2 . "DM_unip_list.txt";
	$fajl1 = $mappa . "sqltable.A.thaliana-S.cerevisiae.txt";
	$fajl2 = $mappa . "sqltable.H.sapiens-S.cerevisiae.txt";
	$fajl3 = $mappa . "sqltable.H.sapiens-S.pombe.txt";
	$fajl4 = $mappa . "sqltable.S.cerevisiae-S.pombe.txt";
	$fajl5 = $mappa . "sqltable.A.thaliana-H.sapiens.txt";
	$fajl6 = $mappa . "sqltable.A.thaliana-S.pombe.txt";
	$fajl7 = $mappa . "sqltable.A.thaliana-D.melanogaster.txt";
	$fajl8 = $mappa . "sqltable.D.melanogaster-H.sapiens.txt";
	$fajl9 = $mappa . "sqltable.D.melanogaster-S.cerevisiae.txt";
	$fajl10 = $mappa . "sqltable.D.melanogaster-S.pombe.txt";


	$tha = "A.thaliana";
	$hsa = "H.sapiens";
	$cer = "S.cerevisiae";
	$pom = "S.pombe";
	$dro = "D.melanogaster";
	
	$hiba = "";
	
	$fajl_beolvas01 = fopen($fajl01,"r");
	if(!$fajl_beolvas01) $hiba .= "Nem tudtam beolvasni a <b>". $fajl01 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas02 = fopen($fajl02,"r");
	if(!$fajl_beolvas02) $hiba .= "Nem tudtam beolvasni a <b>". $fajl02 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas03 = fopen($fajl03,"r");
	if(!$fajl_beolvas03) $hiba .= "Nem tudtam beolvasni a <b>". $fajl03 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas04 = fopen($fajl04,"r");
	if(!$fajl_beolvas04) $hiba .= "Nem tudtam beolvasni a <b>". $fajl04 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a <b>". $fajl1 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a <b>". $fajl2 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas3 = fopen($fajl3,"r");
	if(!$fajl_beolvas3) $hiba .= "Nem tudtam beolvasni a <b>". $fajl3 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas3b = fopen($fajl3,"r");
	if(!$fajl_beolvas3b) $hiba .= "Nem tudtam beolvasni a <b>". $fajl3 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas4 = fopen($fajl4,"r");
	if(!$fajl_beolvas4) $hiba .= "Nem tudtam beolvasni a <b>". $fajl4 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas5 = fopen($fajl5,"r");
	if(!$fajl_beolvas5) $hiba .= "Nem tudtam beolvasni a <b>". $fajl5 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas6 = fopen($fajl6,"r");
	if(!$fajl_beolvas6) $hiba .= "Nem tudtam beolvasni a <b>". $fajl6 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas7 = fopen($fajl7,"r");
	if(!$fajl_beolvas7) $hiba .= "Nem tudtam beolvasni a <b>". $fajl7 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas8 = fopen($fajl8,"r");
	if(!$fajl_beolvas8) $hiba .= "Nem tudtam beolvasni a <b>". $fajl8 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas8b = fopen($fajl8,"r");
	if(!$fajl_beolvas8b) $hiba .= "Nem tudtam beolvasni a <b>". $fajl8 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas9 = fopen($fajl9,"r");
	if(!$fajl_beolvas9) $hiba .= "Nem tudtam beolvasni a <b>". $fajl9 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas10 = fopen($fajl10,"r");
	if(!$fajl_beolvas10) $hiba .= "Nem tudtam beolvasni a <b>". $fajl10 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas10b = fopen($fajl10,"r");
	if(!$fajl_beolvas10b) $hiba .= "Nem tudtam beolvasni a <b>". $fajl10 ."</b> fájlt (lekérő) hozzáadásra!";

	if($hiba != "") die($hiba);

/* függvény az egyes listák beolvasásához */

class Lekeres {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $return;
	public $list;
	public $tarolo = array();
	public $f1;
	public $f2;
	public $volt = 0;
	public $nemvolt = array(); 
	public $groups = array();
	public $nincs = array(); 

	private function leker_lista($fajl, $beolv) {

		$fajl_tartalom = fread($beolv, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$sor = 0;
		$lekeres_lista_geneid = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
		
			$sor++;
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$mezo = explode("\t",$sor_tartalom);
				if(!in_array(trim($mezo[0]), $lekeres_lista_geneid)) $lekeres_lista_geneid[] = trim($mezo[0]);
			
			}	
		}
		$this->volt = count($lekeres_lista_geneid);
		return $lekeres_lista_geneid;
	}

	private function leker($fajl, $beolv, $faj1, $faj2, $gl_list) {

		$fajl_tartalom = fread($beolv, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$sor = 0;
		$groupping = array();
		$groupping_sp = array();
		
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

					if(!array_key_exists($c, $groupping_sp)) $groupping_sp[$c] = $a;
					// $groupping_sp >> (1) uniprot id -- (2) species name
			
				}	
		}

		$parok = array();
		$percentek = array();
		$faj1 = trim($faj1);
		$nincs_benne = array();

		foreach ($groupping as $group => $arri) {

			foreach ($groupping[$group][$faj1] as $unip => $percent) {

				if( !in_array($unip, $gl_list) ) continue;

				foreach ($groupping[$group][$faj2] as $unip2 => $percent2) {

					if(!array_key_exists($unip, $parok)) $parok[$unip] = array($unip2);
					else $parok[$unip][] = $unip2;

					$percentek[$unip] = $percent;
					$percentek[$unip2] = $percent2;
					$this->groups[$unip] = $group;
					$this->groups[$unip2] = $group;

					if(!in_array($unip, $nincs_benne)) $nincs_benne[] = $unip;
				
				}
			}	
		}

		$tenyleg_nincs_benne = array();
		foreach ($gl_list as $k => $unip) {
			if( !in_array($unip, $nincs_benne) ) $tenyleg_nincs_benne[] = $unip;
		}

		$this->nemvolt[] = $this->volt - count($nincs_benne);
		$this->nincs[] = $tenyleg_nincs_benne;
		$vissza = array($parok, $percentek);
		return $vissza;
	}

	private function createCsv($parok, $percentek){

		$v = "";
		foreach ($parok as $unip => $arri) {
			foreach ($arri as $num => $unip2) $v .= $unip.";".$percentek[$unip].";".$unip2.";".$percentek[$unip2]."\n"; //  // $v .= $unip2 ."\n "; 
		}

		return substr($v, 0, -2);
	}

	private function createCsvFinal($parok, $faj2, $percentek) {

		$v = "";

		foreach ($parok as $unip => $arri) {
			foreach ($arri as $num => $unip2) $v .= $unip.";".$percentek[$unip].";".$this->f1.";".$unip2.";".$percentek[$unip2].";".$faj2 .";INP". str_pad( $this->groups[$unip] , 4, "0", STR_PAD_LEFT)  ."\n";
		}

		return $v;
	}

	public function Lekeres($fajl2, $beolv2) {
		$this->list = self::leker_lista($fajl2, $beolv2);
	}

	public function PrintKi($fajl, $beolv, $faj1, $faj2) {

		$this->f1 = $faj1;
		$this->return = self::leker($fajl, $beolv, $faj1, $faj2, $this->list);
		$vissza = self::createCsv($this->return[0], $this->return[1]);
		$this->tarolo[$faj2] = $this->return;
		return $vissza;
	}

	public function PrintCsvFinal($faj2) {
		
		$lekeres = $this->tarolo[$faj2];
		$vissza = self::createCsvFinal($lekeres[0], $faj2,$lekeres[1]);
		return $vissza;
	}

}

class Zolika {

	public $return;
	private $tha = "A.thaliana";
	private $hsa = "H.sapiens";
	private $cer = "S.cerevisiae";
	private $pom = "S.pombe";
	private $dro = "D.melanogaster";

	public function Zolika ($beolv){
		
		$sor = 0;
		$percentek = array($this->tha => array(), $this->hsa => array(), $this->cer => array(), $this->pom => array(), $this->dro => array());
		$pairing = array();
		$ujsor = explode("\n",$beolv);
		$sor_mentes = array();

		$rov = array();
		$rov[$this->tha] = "AT";
		$rov[$this->hsa] = "HS";
		$rov[$this->cer] = "SC";
		$rov[$this->pom] = "SP";
		$rov[$this->dro] = "DM";


		$human = array();
		$human_b = array();
		$human_bc = array();
		$pombe = array();
		$pombe_b = array();
		$drosi = array();
		$drosi_b = array();

		foreach ($ujsor as $sor_id => $sor_tartalom) {
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip1 = trim($mezo[0]); //unip1
				$perc1 = trim($mezo[1]); //percent
				$faj1 = trim($mezo[2]); //faj
				$unip2 = trim($mezo[3]); //unip2
				$perc2 = trim($mezo[4]); //percent
				$faj2 = trim($mezo[5]); //faj

				if(!array_key_exists($faj2, $percentek[$faj1])) $percentek[$faj1][$faj2] = array($unip1 => array($unip2 => array($perc1 => $perc2)));
				elseif(!array_key_exists($unip1, $percentek[$faj1][$faj2])) $percentek[$faj1][$faj2][$unip1] = array($unip2 => array($perc1 => $perc2));
				elseif(!array_key_exists($unip2, $percentek[$faj1][$faj2][$unip1])) $percentek[$faj1][$faj2][$unip1][$unip2] = array($perc1 => $perc2);
				// $percentek >> (1) faj1 >> (2) faj2 >> (3) unip1  >> (4) unip2 >> (5) percent1 -- (6) percent2

				$key = $unip1 . "-" . $sor;
				$sor_mentes[$key] = trim($sor_tartalom);

				if ($faj1 == $this->hsa) {

					if(!array_key_exists($faj2, $human)) $human[$faj2] = array( $unip2 => array( $unip1 ));
					elseif(!array_key_exists($unip2, $human[$faj2])) $human[$faj2][$unip2] = array( $unip1 );
					else $human[$faj2][$unip2][] = $unip1;

					$capoc = $rov[$faj1]."-".$rov[$faj2];

					if(!array_key_exists($unip1, $human_b) ) $human_b[$unip1] = $capoc;
					elseif($human_b[$unip1] != $capoc) $human_b[$unip1] .= ",".$rov[$faj1]."-".$rov[$faj2];

					$human_bc[$unip1] = $faj2;

				}

				if ($faj1 == $this->pom) {

					if(!array_key_exists($faj2, $pombe)) $pombe[$faj2] = array( $unip2 => array( $unip1 ));
					elseif(!array_key_exists($unip2, $pombe[$faj2])) $pombe[$faj2][$unip2] = array( $unip1 );
					else $pombe[$faj2][$unip2][] = $unip1;

					if(!array_key_exists($unip1, $pombe_b) ) $pombe_b[$unip1] = array( $unip2 );
					else $pombe_b[$unip1][] = $unip2;	

				}

				if ($faj1 == $this->dro) {

					if(!array_key_exists($faj2, $drosi)) $drosi[$faj2] = array( $unip2 => array( $unip1 ));
					elseif(!array_key_exists($unip2, $drosi[$faj2])) $drosi[$faj2][$unip2] = array( $unip1 );
					else $drosi[$faj2][$unip2][] = $unip1;

					if(!array_key_exists($unip1, $drosi_b) ) $drosi_b[$unip1] = array( $unip2 );
					else $drosi_b[$unip1][] = $unip2;	

				}
				
				if ($faj1 != $this->cer ) continue;

				if(!array_key_exists($faj2, $pairing)) $pairing[$faj2] = array($key => $unip2);
				else $pairing[$faj2][$key] = $unip2;					
			
			}	
		}

		$parok = array();
		$percentek = array();
		$faj1 = trim($faj1);
		$v = "";

		foreach ($pairing as $faj2 => $arri) {

			foreach ($arri as $key => $unip2) {

				$mezo = explode("-",$key);
				$v .= $sor_mentes[$key] . ";";

				$v1 = "";
				$v2 = "";
				$v3 = "";

				if( ($faj2 == $this->tha) AND (array_key_exists($unip2, $pombe[$faj2]) ) )  $v1 .= "POMBE-A.THALIANA";
				if( ($faj2 == $this->pom) AND (array_key_exists($unip2, $pombe_b) ) )  $v1 .= (($v1 == "") ? "POMBE-A.THALIANA-XYZ" : ",POMBE-A.THALIANA-XYZ");
				if( ($faj2 == $this->hsa) AND (array_key_exists($unip2, $pombe[$faj2]) ) )  $v1 .= (($v1 == "") ? "HUMAN-POMBE" : ",HUMAN-POMBE");
				if( ($faj2 == $this->dro) AND (array_key_exists($unip2, $pombe[$faj2]) ) )  $v1 .= (($v1 == "") ? "SP-DM" : ",SP-DM");
				
				if( $v1 == "" ) $v .= "NONE;";
				else $v .= $v1 . ";";

				if( ($faj2 == $this->tha) AND (array_key_exists($unip2, $human[$faj2]) ) )  $v2 .= "HUMAN-A.THALIANA";
				if( ($faj2 == $this->pom) AND (array_key_exists($unip2, $human[$faj2]) ) )  $v2 .= (($v2 == "")?"HUMAN-POMBE":",HUMAN-POMBE");
				if( ($faj2 == $this->hsa) AND (array_key_exists($unip2, $human_b) ) )  $v2 .= (($v2 == "") ? $human_bc[$unip2] :",".$human_bc[$unip2]);
				if( ($faj2 == $this->dro) AND (array_key_exists($unip2, $human[$faj2]) ) )  $v2 .= (($v2 == "")?"HS-DM":",HS-DM");
				
				if( $v2 == "" ) $v .= "NONE;";
				else $v .= $v2 . ";";

				if( ($faj2 == $this->tha) AND (array_key_exists($unip2, $drosi[$faj2]) ) )  $v3 .= "AT-DM";
				if( ($faj2 == $this->pom) AND (array_key_exists($unip2, $drosi[$faj2]) ) )  $v3 .= (($v3 == "")?"SP-DM":",SP-DM");
				if( ($faj2 == $this->hsa) AND (array_key_exists($unip2, $drosi[$faj2]) ) )  $v3 .= (($v3 == "")?"HS-DM":",HS-DM");
				if( ($faj2 == $this->dro) AND (array_key_exists($unip2, $drosi_b) ) )  $v3 .= (($v3 == "")?"AT-DM-XYZ":",AT-DM-XYZ");
				
				if( $v3 == "" ) $v .= "NONE;";
				else $v .= $v3 . ";";

				$v .= "\n";
			}	
		}

		$this->return = $v;
	}
}

class Zolika2 {

	public $return;
	private $tha = "A.thaliana";
	private $hsa = "H.sapiens";
	private $cer = "S.cerevisiae";
	private $pom = "S.pombe";
	private $dro = "D.melanogaster";

	public function Zolika2 ($beolv){
		
		$sor = 0;
		$percentek = array($this->tha => array(), $this->hsa => array(), $this->cer => array(), $this->pom => array());
		$plusszok = array($this->tha => array(), $this->hsa => array(), $this->cer => array(), $this->pom => array());
		$pairing = array();
		$ujsor = explode("\n",$beolv);

		foreach ($ujsor as $sor_id => $sor_tartalom) {
				
			if ( empty($sor_tartalom) ) continue;
			else {
			
				$sor++;
				$mezo = explode(";",$sor_tartalom);

				$unip1 = trim($mezo[0]); //unip1
				$perc1 = trim($mezo[1]); //percent
				$faj1 = trim($mezo[2]); //faj
				$unip2 = trim($mezo[3]); //unip2
				$perc2 = trim($mezo[4]); //percent
				$faj2 = trim($mezo[5]); //faj
				$plussz1 = trim($mezo[6]); //faj				
				$plussz2 = trim($mezo[7]); //faj

				if(!array_key_exists($unip2, $percentek[$faj2])) $percentek[$faj2][$unip2] = $perc2;
				if(!array_key_exists($unip1, $percentek[$faj1])) $percentek[$faj1][$unip1] = $perc1;
				// $percentek >> (1) fajX >> (2) unipX >> (3) percX

				if(!array_key_exists($unip2, $plusszok[$faj2])) $plusszok[$faj2][$unip2] = $plussz1 . ";" . $plussz2;

				if(!array_key_exists($unip1, $pairing)) $pairing[$unip1] = array($faj2 => array($unip2));
				else $pairing[$unip1][$faj2][] = $unip2;				
			
			}	
		}

		$v = "";

		foreach ($pairing as $unip1 => $arri) {

			$v .= $this->cer . ";" . $unip1 . " (" . $percentek[$faj1][$unip1] . ");";
			$v .= self::mezotkeszit($this->pom, $arri, $percentek, $plusszok);
			$v .= self::mezotkeszit($this->hsa, $arri, $percentek, $plusszok);	
			$v .= self::mezotkeszit($this->tha, $arri, $percentek, $plusszok);
			$v .= "\n";			
		}

		$this->return = $v;
	}

	private function mezotkeszit($faj, $arri, $percs, $splits){

		$v = "";

		if(!array_key_exists($faj, $arri)) $v .= $faj . ";" . "NONE" . ";" . "n/a" . ";" . "n/a" . ";";
		else {
			
			$v .= $faj . ";";
			$v1 = "";
			$v2 = "";
			$v3 = "";

			foreach ($arri[$faj] as $num => $unip2 ) {
	
				$ToSplit = explode(";",$splits[$faj][$unip2]);
				$v1 .= $unip2 . " (" . $percs[$faj][$unip2] . "), ";
				$v2 .= $ToSplit[0] . ", ";
				$v3 .= $ToSplit[1] . ", ";
			}
			$v .= substr($v1, 0, -2) . ";" . substr($v2, 0, -2) . ";" . substr($v3, 0, -2) . ";";					
		}
		return $v;
	}
}




/* RESULT */

$sor1 = new Lekeres($fajl01, $fajl_beolvas01);
$sor2 = new Lekeres($fajl02, $fajl_beolvas02);
$sor3 = new Lekeres($fajl03, $fajl_beolvas03);
$sor4 = new Lekeres($fajl04, $fajl_beolvas04);

?>
<HTML>
<p>
	<H1 style="text-align: center;">inParanoid w/ D. melanogaster</H1>
</p>
<TABLE>
<TR style="text-align: center; width: 1300px;">
	<TD style="width: 325px;">
		<div style="font-style: italic; color: #0038EE;"><b>S. cerevisiae</b> - A. thaliana (<i>Jorgensen list</i>)</div>
		<div style="padding: 0px;">
			<TEXTAREA rows="15" cols="35"><?php print $sor1->PrintKi($fajl1, $fajl_beolvas1, $cer, $tha); ?></TEXTAREA>
		</div>
		<div>From the list <b><?php print $sor1->volt;?></b> proteins, not contained: <b><?php print $sor1->nemvolt[0];?></b> protein</div>
		<div><TEXTAREA rows="5" cols="35"><?php foreach ($sor1->nincs[0] as $k => $v) print $v."\n"; ?></TEXTAREA></div>
	</TD>
	<TD style="width: 325px;">
		<div style="font-style: italic; color: #0038EE;"><b>S. cerevisiae</b> - H. sapiens (<i>Jorgensen list</i>)</div>
		<div style="padding: 0px;">
			<TEXTAREA rows="15" cols="35"><?php print $sor1->PrintKi($fajl2, $fajl_beolvas2, $cer, $hsa); ?></TEXTAREA>
		</div>
		<div>From the list <b><?php print $sor1->volt;?></b> proteins, not contained: <b><?php print $sor1->nemvolt[1];?></b> protein</div>
		<div><TEXTAREA rows="5" cols="35"><?php foreach ($sor1->nincs[1] as $k => $v) print $v."\n"; ?></TEXTAREA></div>
	</TD>
	<TD style="width: 325px;">
		<div style="font-style: italic; color: #0038EE;"><b>S. cerevisiae</b> - S. pombe (<i>Jorgensen list</i>)</div>
		<div style="padding: 0px;">
			<TEXTAREA rows="15" cols="35"><?php print $sor1->PrintKi($fajl4, $fajl_beolvas4, $cer, $pom); ?></TEXTAREA>
		</div>
		<div>From the list <b><?php print $sor1->volt;?></b> proteins, not contained: <b><?php print $sor1->nemvolt[2];?></b> protein</div>
		<div><TEXTAREA rows="5" cols="35"><?php foreach ($sor1->nincs[2] as $k => $v) print $v."\n"; ?></TEXTAREA></div>
	</TD>
	<TD style="width: 325px;">
		<div style="font-style: italic; color: #0038EE;"><b>S. cerevisiae</b> - D. melanogaster (<i>Jorgensen list</i>)</div>
		<div style="padding: 0px;">
			<TEXTAREA rows="15" cols="35"><?php print $sor1->PrintKi($fajl9, $fajl_beolvas9, $cer, $dro); ?></TEXTAREA>
		</div>
		<div>From the list <b><?php print $sor1->volt;?></b> proteins, not contained: <b><?php print $sor1->nemvolt[3];?></b> protein</div>
		<div><TEXTAREA rows="5" cols="35"><?php foreach ($sor1->nincs[3] as $k => $v) print $v."\n"; ?></TEXTAREA></div>
	</TD>
</TR>
<TR style="text-align: center; width: 1300px;">
	<TABLE>
	<TR>
		<TD colspan=2 style="text-align: center;">
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>S. pombe</b> - A. thaliana (<i>PoMBase Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor2->PrintKi($fajl6, $fajl_beolvas6, $pom, $tha); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor2->volt;?></b> proteins, not contained: <b><?php print $sor2->nemvolt[0];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 434px;">
			<div style="font-style: italic; color: #0038EE;"><b>S. pombe</b> - H. sapiens (<i>PoMBase Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor2->PrintKi($fajl3, $fajl_beolvas3, $pom, $hsa); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor2->volt;?></b> proteins, not contained: <b><?php print $sor2->nemvolt[1];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>S. pombe</b> - D. melanogaster (<i>PoMBase Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor2->PrintKi($fajl10, $fajl_beolvas10, $pom, $dro); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor2->volt;?></b> proteins, not contained: <b><?php print $sor2->nemvolt[2];?></b> protein</div>
		</TD>
		</TD>
	</TR>
	</TABLE>
</TR>
<TR style="text-align: center; width: 1300px;">
	<TABLE>
	<TR>
		<TD colspan=2 style="text-align: center;">
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>H. sapiens</b> - A. thaliana (<i>PoMBase HS Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor3->PrintKi($fajl5, $fajl_beolvas5, $hsa, $tha); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor3->volt;?></b> proteins, not contained: <b><?php print $sor3->nemvolt[0];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 434px;">
			<div style="font-style: italic; color: #0038EE;"><b>H. sapiens</b> - S. pombe (<i>PoMBase HS Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor3->PrintKi($fajl3, $fajl_beolvas3b, $hsa, $pom); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor3->volt;?></b> proteins, not contained: <b><?php print $sor3->nemvolt[1];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>H. sapiens</b> - D. melanogaster (<i>PoMBase HS Ortholog list</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor3->PrintKi($fajl8, $fajl_beolvas8, $hsa, $dro); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor3->volt;?></b> proteins, not contained: <b><?php print $sor3->nemvolt[2];?></b> protein</div>
		</TD>
		</TD>
	</TR>
	</TABLE>
</TR>
<TR style="text-align: center; width: 1300px;">
	<TABLE>
	<TR>
		<TD colspan=2 style="text-align: center;">
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>D. melanogaster</b> - A. thaliana (<i>DM Ortholog List</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor4->PrintKi($fajl7, $fajl_beolvas7, $dro, $tha); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor4->volt;?></b> proteins, not contained: <b><?php print $sor4->nemvolt[0];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 434px;">
			<div style="font-style: italic; color: #0038EE;"><b>D. melanogaster</b> - S. pombe (<i>DM Ortholog List</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor4->PrintKi($fajl10, $fajl_beolvas10b, $dro, $pom); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor4->volt;?></b> proteins, not contained: <b><?php print $sor4->nemvolt[1];?></b> protein</div>
		</TD>
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>D. melanogaster</b> - H. sapiens (<i>DM Ortholog List</i>)</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor4->PrintKi($fajl8, $fajl_beolvas8b, $dro, $hsa); ?></TEXTAREA>
			</div>
			<div>From the list <b><?php print $sor4->volt;?></b> proteins, not contained: <b><?php print $sor4->nemvolt[2];?></b> protein</div>
		</TD>
		</TD>
	</TR>
	</TABLE>
</TR>
<TR style="text-align: center; width: 1200px;">
	<TABLE>
	<TR>
		<TD colspan=3 style="text-align: center;">
		<TD style="text-align: center; width: 1000px;">
			<div style="font-weight: 800; font-style: italic; color: #0038EE;">Final Merged CSV</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="100"><?php 

					$printki = $sor1->PrintCsvFinal($tha);
					$printki .= $sor1->PrintCsvFinal($hsa); 
					$printki .= $sor1->PrintCsvFinal($pom);
					$printki .= $sor1->PrintCsvFinal($dro);
					$printki .= $sor2->PrintCsvFinal($tha);
					$printki .= $sor2->PrintCsvFinal($hsa);
					$printki .= $sor2->PrintCsvFinal($dro);
					$printki .= $sor3->PrintCsvFinal($tha); 
					$printki .= $sor3->PrintCsvFinal($pom);
					$printki .= $sor3->PrintCsvFinal($dro);
					$printki .= $sor4->PrintCsvFinal($tha); 
					$printki .= $sor4->PrintCsvFinal($pom);
					$printki .= $sor4->PrintCsvFinal($hsa);

					print $printki;

				?>
				</TEXTAREA>
			</div>
		</TD>
	</TR>
	</TABLE>
</TR>
<TR style="text-align: center; width: 1200px;">
	<TABLE>
	<TR>
		<TD colspan=3 style="text-align: center;">
		<TD style="text-align: center; width: 1000px;">
			<div style="font-weight: 800; font-style: italic; color: #0038EE;">Final Result CSV</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="100"><?php 

					$irdki = new Zolika ($printki);
					$final_query = $irdki->return;
					print $irdki->return;

				?>
				</TEXTAREA>
			</div>
		</TD>
	</TR>
	</TABLE>
</TR>
<TR style="text-align: center; width: 1200px;">
	<TABLE>
	<TR>
		<TD colspan=3 style="text-align: center;">
		<TD style="text-align: center; width: 1000px;">
			<div style="font-weight: 800; font-style: italic; color: #0038EE;">Final Result to Query</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="100"><?php 

					//$irdki = new Zolika2 ($final_query);
					//print $irdki->return;

				?>
				</TEXTAREA>
			</div>
		</TD>
	</TR>
	</TABLE>
</TR>
</TABLE>
</HTML>

<?php print "! GAME OVER !"; ?>