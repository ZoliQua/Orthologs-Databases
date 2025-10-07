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
	private $filename = "GOslim.csv";
	private $groups = array();

	public function FajlBeolvas($time_start) {

		$GO_link = "http://www.geneontology.org/ontology/subsets/goslim_generic.obo";

		$hiba = "";
		$fajl_beolvas = fopen($GO_link, "r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $GO_link . "</b> fájlt hozzáadásra!";

		if($hiba != "") die($hiba);

		self::FajlOpen($this->f2);

		$sor = 0;
		$GOs = array();
		$GOarray = array();

		while (($sor_tartalom = fgets($fajl_beolvas, 4096)) !== false) {

			$sor++;
					
			if ( empty($sor_tartalom) ) continue;
			else {

				if(trim($sor_tartalom) == "[Term]") {

					$GO_term = fgets($fajl_beolvas, 4096);
					$GO_name = fgets($fajl_beolvas, 4096);
					$GO_namespace = fgets($fajl_beolvas, 4096);

					if(trim($GO_namespace) != "namespace: biological_process") continue;

					$GOs[str_replace("id: ", "", trim($GO_term))] = str_replace("name: ", "", trim($GO_name));

					$this->output .= str_replace("id: ", "", trim($GO_term)) . ";" . str_replace("name: ", "", trim($GO_name)) . "\n";
					$this->return .= "<B>" . $GO_term . "</B> term processed.<BR>";

					$GOarray[] = "\"" . str_replace("id: ", "", trim($GO_term)) . "\""; // => \"" . str_replace("name: ", "", trim($GO_name)) . "\"";

					self::FajlKiir();

				}				

			}

		}

		print "\$GO_slims = array(" . implode(", ", $GOarray) . ");";

		self::FajlKiir(true);
		self::TimeEnd($time_start);

		return true;
	}


	private function FajlKiir($last = false){

		fwrite($this->kiirfajl_beolvasva, $this->output);
		$this->output = "";

		if($last) {
			$this->return .= "<BR>\nQuery wrote <B>" . $this->f2 . $this->filename . "</B> file <B>" . self::SzepSzam($this->kiirsor + 1) . "</B> times<BR>\n";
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

	    return true;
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
