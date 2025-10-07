<!DOCTYPE html>
<?php 

/* (c) Zoltán Dul 2015 */
/* Gene Ontology Query */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

$time_start = microtime(true);

class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $output = "";
	public $return = "";
	private $f1 = "source/";
	private $f2 = "output/";
	private $kiirfajl;
	private $kiirsor = 0;
	private $kiirfajl_beolvasva;
	private $filename = "";
	private $groups = array();

	public function FajlBeolvas($time_start) {

		$hiba = "";
		$separator = "\t";

		$this->filename = "mapping_at.txt";
		self::FajlOpen($this->f2);

		$locus2tair = array();
		$uniprot2tair = array();
		$locus2uniprot = array();

		$fajl1 = $this->f1 . "mapping_at_locus2tairb.txt";
		$fajl2 = $this->f1 . "mapping_at_uniprot2tairb.txt";
		
		$fajl_beolvas1 = fopen($fajl1,"r");
		if(!$fajl_beolvas1) $hiba .= "Nem tudtam beolvasni a <b>". $fajl1 ."</b> fájlt (lekérő) hozzáadásra!";

		$fajl_beolvas2 = fopen($fajl2,"r");
		if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a <b>". $fajl2 ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas1, filesize($fajl1));
		$ujsor = explode($this->szetszed1, $fajl_tartalom);
		if(count($ujsor) < 100 ) $ujsor = explode($this->szetszed2, $fajl_tartalom);

		foreach ($ujsor as $sor_id => $sor_tartalom) {

			$mezo = explode($separator, $sor_tartalom);

			if(! array_key_exists($mezo[1], $locus2tair)) $locus2tair[$mezo[1]] = array($mezo[0]);
			elseif(! in_array($mezo[0], $locus2tair[$mezo[1]]) ) $locus2tair[$mezo[1]][] = $mezo[0];
			
		}

		$fajl_tartalom = fread($fajl_beolvas2, filesize($fajl2));
		$ujsor = explode($this->szetszed1, $fajl_tartalom);
		if(count($ujsor) < 100 ) $ujsor = explode($this->szetszed2, $fajl_tartalom);

		foreach ($ujsor as $sor_id => $sor_tartalom) {

			$mezo = explode($separator, $sor_tartalom);

			if(! array_key_exists($mezo[1], $locus2tair)) continue;
			else {

				foreach ($locus2tair[$mezo[1]] as $n => $locus) {
					if(! array_key_exists($locus, $locus2uniprot)) $locus2uniprot[$locus] = array($mezo[0]);
					else $locus2uniprot[$locus][] = $mezo[0];
				}

			}
			
		}

		foreach ($locus2uniprot as $locus => $unipArray) {
			
			foreach ($unipArray as $nr => $unip) $this->output .= "$unip\tlocus:$locus\n";

		}

		self::FajlKiir(true);
		self::TimeEnd($time_start);

		return true;
	}


	private function FajlKiir($last = false){

		fwrite($this->kiirfajl_beolvasva, $this->output);
		$this->output = "";

		if($last) {
			$this->return .= "<BR>\nQuery wrote <B>" . $this->f2 . $this->filename . "</B> file <B>" . self::SzepSzam($this->kiirsor + 1) . "</B> times<BR><BR>\n";
			$this->kiirsor = 0;
		}
		else $this->kiirsor++;

		return true;
	}

	private function FajlOpen( $folder) {

		$fajlname = $folder . $this->filename;

		$hiba = "";
		$fajl_beolvas = fopen($fajlname,"w+");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajlname . "</b> fájlt hozzáadásra!";

		if($hiba != "") die($hiba);
		$this->kiirfajl_beolvasva = $fajl_beolvas;

	    return $fajlname;
	}

	private function SzepSzam($szam){

		$length = strlen($szam);

		if($length % 3 == 0) $i = 3;
		elseif($length % 3 == 1) $i = 1;
		elseif($length % 3 == 2) $i = 2;

		$return_szam = array();
		$return_szam[] = substr($szam, 0, $i);

		for ($i=$i; $i < $length; $i+=3) $return_szam[] = substr($szam, $i, 3);

		if($length <= 3) return $szam;
		else return implode(".", $return_szam);

	}

	private function TimeEnd($time_start) {

		$time_end = microtime(true);
		$exection_time = $time_end - $time_start;

		$hours = (int) ($exection_time / 3600);
		$minutes = ( (int) ($exection_time / 60) ) - ($hours * 60);
		$seconds = $exection_time - ( ( $hours * 3600 ) + ( $minutes * 60 ) );

		$txt = $hours . " hours " . $minutes . " minutes and " . substr($seconds, 0, 5) . " seconds. [" . $exection_time . "]";

		$this->return .= "<p>The execution time was $txt</p>\n<p>QUERY OVER</p>";

		return true;
	}
}

$process = new FajlBeolvas($time_start);

?>
<html lang="en">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8">
	<title>Query My GO IDs</title>
</head>
<body>

<div id="wrap">
<h1>GO TERM QUERIER</h1>
<?php print $process->return; ?>
</div>
</body>
</html>
