<?php

/* (c) Dúl Zoltán 2012, 2015 */
/* BioGrid Handler - Main Include File */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '10240M');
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

class FajlCleaner {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $f1 = "source/";
	public $f2 = "output/";
	public $kiirfajl = "";
	public $kiirfajl_beolvasva = false;
	public $faj = array("Arabidopsis thaliana", "Saccharomyces cerevisiae", "Schizosaccharomyces pombe", "Drosophila melanogaster", "Homo sapiens", "Caenorhabditis elegans", "Danio rerio");
	public $sorsz = 0;
	public $ext = ".txt";
	public $message = array();
	public $fajl_name = "";
	public $ujsor = "";

	public function FajlCleaner($fajl_source){

		$this->kiirfajl = $this->f1 . self::generateFileName( $this->f1 );
		$fajl = $this->f1 . $fajl_source;

		$fajl_beolvas = self::FajlBeolvas($fajl,"r");
		
		/* FAJL BEOLVAS */

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);

		$this->ujsor = $ujsor;

		fclose($fajl_beolvas);

		$this->message[] = "I read from '".$fajl."' file <B>" . NumbR(count($ujsor)) . "</B> lines.";

		return true;
	}

	public function Messager(){

		$print_out = "";

		foreach ($this->message as $n => $message) $print_out .= $message . "<BR>\n";
	
		return $print_out;
	}

	public function FajlBeolvas($fajl, $mire = "r") {

		$hiba = "";

		$fajl_beolvas = fopen($fajl, $mire);
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>". $fajl ."</b> fájlt hozzáadásra!";

		if($hiba != "") die($hiba);

		return $fajl_beolvas;
	}

	public function FajlKiir($mitirjunk){

		fwrite($this->kiirfajl_beolvasva, $mitirjunk);
		return true;
	}

	public function generateFileName( $folder, $length = 10 ) {

		$dateToday = date("ymd_Him");
 		$randomNumber = rand(10,99);

	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';

	    for ($i = 0; $i < $length; $i++) $randomString .= $characters[rand(0, strlen($characters) - 1)];

	    $randomString = "QUERY" . "_" . $dateToday . "_" . $randomString . $this->ext;
		$fajlname = $folder . $randomString;

		$fajlname = $folder . $this->fajl_name . $this->ext;

		$hiba = "";
		$fajl_beolvas = fopen($fajlname,"w+");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajlname . "</b> fájlt hozzáadásra!";
		
		if($hiba != "") die($hiba);
		$this->kiirfajl_beolvasva = $fajl_beolvas;

	    return $fajlname;
	}
}

function KiirOldalra($text, $array, $kiir = false){

		$return_brc = $text . "<BR>";
		$return_brc .= "<TEXTAREA cols=100 rows=8 style=\"background-color: #d1d1d1;\">\n";

		$return = "";

		foreach ($array as $id => $v) {

			$sorocska = "";

			if (!is_array($v)) {
				$return .= $v . "\n"; 
				continue;
			}

			foreach ($v as $id2 => $printki) $sorocska .= $printki . ";";
			$return .= substr($sorocska, 0, -1) . "\n"; 
		}

		if($kiir) $kiir = Kiir(substr($return, 0, -1), $kiir);

		$return = $return_brc . $return;
		$return .= "</TEXTAREA><BR>" . ( (!$kiir) ? "" : $kiir . "<BR>") . "<BR>\n";

		return $return;
}

function Kiir($mitirjak, $hova){

		global $f3;
		global $faj;
		global $faj_nev;
		global $ext;
		
		$hova = $f3 . $faj[$faj_nev]["lil"] . "_" . $hova . $ext;
		$fajl_beolvas = fopen($hova,"w+");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $hova ."</b> fájlt (lekérő) hozzáadásra!";

		fwrite($fajl_beolvas, $mitirjak);
		fclose($fajl_beolvas);

		return "Kiirtam a <B>".$hova."</B> fájlba.";
}

function NumbR($num){

	if(strlen($num) <= 3) return $num;
	elseif(strlen($num) <= 6) return substr($num, 0, 3) . "," . substr($num, 3);
	else return substr($num, 0, 3) . "," . substr($num, 3, 3) . "," . substr($num, 6);
}

?>
<style type="text/css">
body {
	color: #111111;
	font-size: 16px;
	font-family: Courier, Times, serif;
}

p {
	color: #444444;
}

</style>