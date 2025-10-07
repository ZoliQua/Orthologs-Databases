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

		$faj = array();
		$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
		$faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "6239");
		$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
		$faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "7955");
		$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");
		$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
		$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");

		$GOs = array("GO:0051726", "GO:0000910", "GO:0007163", "GO:0000902");

		foreach ($GOs as $num => $go) {
		
			$hiba = "";

			$this->filename = str_replace(":", "-", $go) . "_".date("Ymd-His")."_proteinlist.tsv";
			$this->kiirfajl = self::FajlOpen($this->f2);

			foreach ($faj as $id => $fajom) {

				$spec = rawurlencode($fajom["long"]);

				$queryURL = "http://toaster.lbl.gov:9000/solr/select?defType=edismax&qt=standard&indent=on&wt=csv&rows=10000&start=0&fl=source,bioentity_internal_id,bioentity_label,qualifier,annotation_class,annotation_class_label,reference,evidence_type,evidence_with,aspect,bioentity_name,synonym,type,taxon,date,assigned_by,annotation_extension_class,bioentity_isoform&facet=true&facet.mincount=1&facet.sort=count&json.nl=arrarr&facet.limit=25&hl=true&hl.simple.pre=%3Cem%20class=%22hilite%22%3E&csv.encapsulator=&csv.separator=%09&csv.header=false&csv.mv.separator=%7C&fq=regulates_closure:%22".$go."%22&fq=document_category:%22annotation%22&fq=taxon_closure_label:%22".$spec."%22&facet.field=source&facet.field=assigned_by&facet.field=aspect&facet.field=evidence_type_closure&facet.field=panther_family_label&facet.field=qualifier&facet.field=taxon_closure_label&facet.field=annotation_class_label&facet.field=regulates_closure_label&facet.field=annotation_extension_class_closure_label&q=*:*";

				$fajl_tartalom = file_get_contents($queryURL);
				$this->output = $fajl_tartalom;

				$this->return .= "<B>" . $go . "</B> term queried for <B>" . rawurldecode($spec) . "</B> species.<BR>";

				self::FajlKiir();

			}

			self::FajlKiir(true);

		}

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
