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
	$mappa3 = "output/"; //"_inparanoid/";

	$fajl01 = $mappa2 . "HS_unip_list_neurocrassa_only2.csv";
	$fajl02 = $mappa2 . "NC_unip_list_human.csv";

	$fajl1 = $mappa . "sqltable.H.sapiens-N.crassa.txt";
	$fajl2 = $mappa . "sqltable.H.sapiens-N.crassa.txt";

	$fajl_ki = $mappa3 . "db_inparanoid.csv";

	$ncr = "N.crassa";
	$hsa = "H.sapiens";
	
	$hiba = "";
	
	$fajl_beolvas01 = fopen($fajl01,"r");
	if(!$fajl_beolvas01) $hiba .= "Nem tudtam beolvasni a <b>". $fajl01 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas02 = fopen($fajl02,"r");
	if(!$fajl_beolvas02) $hiba .= "Nem tudtam beolvasni a <b>". $fajl02 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas1 = fopen($fajl1,"r");
	if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a <b>". $fajl1 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvas2 = fopen($fajl2,"r");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a <b>". $fajl2 ."</b> fájlt (lekérő) hozzáadásra!";

	$fajl_beolvaski = fopen($fajl_ki,"w+");
	if(!$fajl_beolvaski) $hiba .= "Nem tudtam beolvasni a <b>". $fajl_ki ."</b> fájlt (lekérő) hozzáadásra!";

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
			foreach ($arri as $num => $unip2){
				
				$percent = ( (string) ($percentek[$unip2] * $percentek[$unip]) );
				if( strpos($percent, ".") ) $percent = str_pad( substr($percent, 0, 5), 5, 0);
				else $percent = str_pad($percent.".", 5, 0);

				$v .= $this->f1 . ";" . $unip . ";" . $faj2 . ";" . $unip2 . ";" . $percent . ";INP". str_pad( $this->groups[$unip] , 4, "0", STR_PAD_LEFT) . ";InParanoid"  ."\n";
			}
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

/* RESULT */

$sor1 = new Lekeres($fajl01, $fajl_beolvas01);
$sor2 = new Lekeres($fajl02, $fajl_beolvas02);

?>
<HTML>
<p>
	<H1 style="text-align: center;">inParanoid w/ D. melanogaster</H1>
</p>
<TABLE>
<TR style="text-align: center; width: 1300px;">
	<TABLE>
	<TR>
		<TD colspan=2 style="text-align: center;">
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>H. sapiens</b> - N. crassa</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor1->PrintKi($fajl1, $fajl_beolvas1, $hsa, $ncr); ?></TEXTAREA>
			</div>
		</TD>
		<TD colspan=2 style="text-align: center;">
		<TD style="text-align: center; width: 433px;">
			<div style="font-style: italic; color: #0038EE;"><b>N. crassa</B> - H. sapiens</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="45"><?php print $sor2->PrintKi($fajl2, $fajl_beolvas2, $ncr, $hsa); ?></TEXTAREA>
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
			<div style="font-weight: 800; font-style: italic; color: #0038EE;">Final Merged CSV</div>
			<div style="padding: 0px;">
				<TEXTAREA rows="15" cols="100"><?php 

					$printki = $sor1->PrintCsvFinal($ncr);
					$printki .= $sor2->PrintCsvFinal($hsa);

					print $printki;

					fwrite($fajl_beolvaski, $printki);
					fclose($fajl_beolvaski);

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