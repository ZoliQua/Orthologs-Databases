<?php

/* 
Ortholog Project 2013
Table Filling File
(c) 2013 Zoltan DUL, DDS
*/

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

$this_file = "mysql_add_table.php";
$time_start = microtime(true);

/* INCLUDES files */

?>
<HTML>
<?php

$FileListofGOs = array();
$source_folder = "output/";
	
/* List of DBs beolvasás $source_folder-ból */

	$iterator = new DirectoryIterator($source_folder);
	$accepted_exts = array("tsv");
	$sor = 0;

	foreach ($iterator as $fileinfo) {

		if($fileinfo->isDot() or $fileinfo->isDir()) continue;

		if($fileinfo->isFile()) {
			if( in_array($fileinfo->getExtension(), $accepted_exts) ) $FileListofGOs[] = $source_folder . $fileinfo->getBasename();	
		}

		$sor++;
	}

/* FileReader Function */

class MergingMachine {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $return = "";
	public $output = "";
	private $kiirfajl_beolvasva;
	private $filename = "GOslimmed_merged.csv";
	private $faj;
	private $kiirsor = 0;

	public function __construct($files, $time_start) {

		$faj_taxid2mid = array();
		$faj_taxid2mid["NCBITaxon:3702"] = "A.thaliana";
		$faj_taxid2mid["NCBITaxon:6239"] = "C.elegans";
		$faj_taxid2mid["NCBITaxon:7227"] = "D.melanogaster";
		$faj_taxid2mid["NCBITaxon:7955"] = "D.rerio";
		$faj_taxid2mid["NCBITaxon:9606"] = "H.sapiens";
		$faj_taxid2mid["NCBITaxon:559292"] = "S.cerevisiae";
		$faj_taxid2mid["NCBITaxon:545124"] = "S.cerevisiae";
		$faj_taxid2mid["NCBITaxon:764097"] = "S.cerevisiae";
		$faj_taxid2mid["NCBITaxon:721032"] = "S.cerevisiae";
		$faj_taxid2mid["NCBITaxon:4932"] = "S.cerevisiae";
		$faj_taxid2mid["NCBITaxon:643680"] = "S.cerevisiae";		
		$faj_taxid2mid["NCBITaxon:4896"] = "S.pombe";

		$this->faj = $faj_taxid2mid;

		self::FajlOpen("output/");

		foreach ($files as $num => $file) self::FileReader($file);

		self::TimeEnd($time_start);
	}

	private function FileReader($fajl, $separator = ";") {

		$hiba = "";
		$sor_run = 0;
		
		$fajl_beolvas = fopen($fajl, "r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$string_start = strpos($fajl, "GO-") + 3;
		$GO = "GO: " . substr($fajl, $string_start, 7);
			
		while (($sor_tartalom = fgets($fajl_beolvas, 4096)) !== false) {

			if ( empty($sor_tartalom) ) continue;
			else {

				$mezo = explode("\t", $sor_tartalom);

				$unip = trim($mezo[1]);
				$subGO = trim($mezo[3]);
				$taxID = trim($mezo[6]);

				$this->output .= $this->faj[$taxID] . ";" . $unip . ";" . $subGO . ";" . $GO . "\n";
						
			}

			$sor_run++;

			if($sor_run % 1000) self::Kiir();
		
		}

		fclose($fajl_beolvas);

		print "<BR>\nQuery processed <B>" . $sor_run . "</B> rows from <B>" . $fajl . "</B>.<BR>\n";
		return true;

	}

	private function Kiir($last = false){

		fwrite($this->kiirfajl_beolvasva, $this->output);
		$this->output = "";

		if($last) {
			$this->return .= "<BR>\nQuery wrote <B>" . $this->f2 . $this->filename . "</B> file <B>" . self::SzepSzam($this->kiirsor) . "</B> times<BR>\n";
			$this->kiirsor = 0;
		}
		else $this->kiirsor++;

		return true;
	}

	private function FajlOpen($folder) {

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

$lekeres = new MergingMachine($FileListofGOs, $time_start);

print $lekeres->return;

?>
Successful End. GAME OVER.
</HTML>