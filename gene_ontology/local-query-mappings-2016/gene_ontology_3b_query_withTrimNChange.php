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
	public $output_short = "";
	public $return = "";
	private $f1 = "source/";
	private $f2 = "output/";
	private $kiirfajl;
	private $kiirsor = 0;
	private $kiirfajl_beolvasva;
	private $filename = "";
	private $Dictionary = array();

	public function FajlBeolvas($time_start) {

		$faj = array();
		$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "NCBITaxon:3702");
		$faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "NCBITaxon:6239");
		$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "NCBITaxon:7227");
		$faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "NCBITaxon:7955");
		$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "NCBITaxon:9606");
		$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "NCBITaxon:559292");
		$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "NCBITaxon:4896");

		$dict = array();
		$dict["TAIR"] = $this->f1 . "Fmapping_at.csv";
		$dict["TAIR_name"] = $this->f1 . "Fmapping_at_name2uni.csv";
		$dict["WB"] = $this->f1 . "Fmapping_ce.csv";
		$dict["FB"] = $this->f1 . "Fmapping_dm.csv";
		$dict["ZFIN"] = $this->f1 . "Fmapping_dr.csv";
		$dict["SGD"] = $this->f1 . "Fmapping_sc.csv";
		$dict["PomBase"] = $this->f1 . "Fmapping_sp.csv";
		$dict["UniProtKB"] = "SKIP";

		foreach ($dict as $type => $fileName) self::LoadDictionary($fileName, $type);

		$GOs = array("GO:0051726", "GO:0000910", "GO:0007163", "GO:0000902", "GO:0008361");
		$GO_slims = array("GO:0000003", "GO:0000902", "GO:0002376", "GO:0003013", "GO:0005975", "GO:0006091", "GO:0006259", "GO:0006397", "GO:0006399", "GO:0006412", "GO:0006457", "GO:0006461", "GO:0006464", "GO:0006520", "GO:0006605", "GO:0006629", "GO:0006790", "GO:0006810", "GO:0006913", "GO:0006914", "GO:0006950", "GO:0007005", "GO:0007009", "GO:0007010", "GO:0007034", "GO:0007049", "GO:0007059", "GO:0007067", "GO:0007155", "GO:0007165", "GO:0007267", "GO:0007568", "GO:0008150", "GO:0008219", "GO:0008283", "GO:0009056", "GO:0009058", "GO:0009790", "GO:0015979", "GO:0016192", "GO:0019748", "GO:0021700", "GO:0022607", "GO:0022618", "GO:0030154", "GO:0030198", "GO:0030705", "GO:0032196", "GO:0034330", "GO:0034641", "GO:0034655", "GO:0040007", "GO:0040011", "GO:0042254", "GO:0042592", "GO:0043473", "GO:0044281", "GO:0044403", "GO:0048646", "GO:0048856", "GO:0048870", "GO:0050877", "GO:0051186", "GO:0051276", "GO:0051301", "GO:0051604", "GO:0055085", "GO:0061024", "GO:0065003", "GO:0071554", "GO:0071941");
		$GOs_n_slims = array("GO:0051726", "GO:0000910", "GO:0007163", "GO:0000902", "GO:0008361", "GO:0000003", "GO:0002376", "GO:0003013", "GO:0005975", "GO:0006091", "GO:0006259", "GO:0006397", "GO:0006399", "GO:0006412", "GO:0006457", "GO:0006461", "GO:0006464", "GO:0006520", "GO:0006605", "GO:0006629", "GO:0006790", "GO:0006810", "GO:0006913", "GO:0006914", "GO:0006950", "GO:0007005", "GO:0007009", "GO:0007010", "GO:0007034", "GO:0007049", "GO:0007059", "GO:0007067", "GO:0007155", "GO:0007165", "GO:0007267", "GO:0007568", "GO:0008150", "GO:0008219", "GO:0008283", "GO:0009056", "GO:0009058", "GO:0009790", "GO:0015979", "GO:0016192", "GO:0019748", "GO:0021700", "GO:0022607", "GO:0022618", "GO:0030154", "GO:0030198", "GO:0030705", "GO:0032196", "GO:0034330", "GO:0034641", "GO:0034655", "GO:0040007", "GO:0040011", "GO:0042254", "GO:0042592", "GO:0043473", "GO:0044281", "GO:0044403", "GO:0048646", "GO:0048856", "GO:0048870", "GO:0050877", "GO:0051186", "GO:0051276", "GO:0051301", "GO:0051604", "GO:0055085", "GO:0061024", "GO:0065003", "GO:0071554", "GO:0071941");
		
		$GOs = $GOs_n_slims;

		foreach ($GOs as $num => $go) {
		
			$hiba = "";

			$this->filename = str_replace(":", "-", $go) . "_".date("Ymd-His")."_proteinlist.tsv";
			$this->kiirfajl = self::FajlOpen($this->f2);

			foreach ($faj as $id => $fajom) {

				$spec = rawurlencode($fajom["long"]);

				$queryURL = "http://toaster.lbl.gov:9000/solr/select?defType=edismax&qt=standard&indent=on&wt=csv&rows=10000&start=0&fl=source,bioentity_internal_id,bioentity_label,annotation_class,annotation_class_label,bioentity_name,taxon&facet=true&facet.mincount=1&facet.sort=count&json.nl=arrarr&facet.limit=25&hl=true&hl.simple.pre=%3Cem%20class=%22hilite%22%3E&csv.encapsulator=&csv.separator=%09&csv.header=false&csv.mv.separator=%7C&fq=regulates_closure:%22".$go."%22&fq=document_category:%22annotation%22&fq=taxon_closure_label:%22".$spec."%22&facet.field=source&facet.field=assigned_by&facet.field=aspect&facet.field=evidence_type_closure&facet.field=panther_family_label&facet.field=qualifier&facet.field=taxon_closure_label&facet.field=annotation_class_label&facet.field=regulates_closure_label&facet.field=annotation_extension_class_closure_label&q=*:*";

				// $fajl_tartalom = file_get_contents($queryURL);
				// $this->output = $fajl_tartalom;
				
				$fajl_beolvas = fopen($queryURL, "r");

				if($fajl_beolvas) {
					while (($sor_tartalom = fgets($fajl_beolvas, 4096)) !== false) {
						$this->output .= self::ChangeIdentifier($sor_tartalom);
		    		}
				}

				fclose($fajl_beolvas);

				$this->return .= "<B>" . $go . "</B> term queried for <B>" . rawurldecode($spec) . "</B> species.<BR>";
		
				self::FajlKiir();
				

			}

			self::FajlKiir(true);

		}

		self::TimeEnd($time_start);

		return true;
	}

	private function LoadDictionary($file, $DictName) {

		$this->Dictionary[$DictName] = array();

		if($file == "SKIP") {
			$this->Dictionary[$DictName] = false;
			return true;
		}

		$fajl_beolvas = fopen($file, "r");

		$fajl_tartalom = fread($fajl_beolvas, filesize($file));
		$ujsor = explode($this->szetszed1, $fajl_tartalom);
		if(count($ujsor) < 10) $ujsor = explode($this->szetszed2, $fajl_tartalom);

		foreach ($ujsor as $sor_id => $sor_tartalom) {

   			 $mezo = explode(";", $sor_tartalom);
   			 $orf = trim($mezo[1]);
   			 $unip = trim($mezo[0]);

   			 if(!array_key_exists($orf, $this->Dictionary[$DictName])) $this->Dictionary[$DictName][$orf] = array($unip);
   			 else $this->Dictionary[$DictName][$orf][] = $unip;

		}

		fclose($fajl_beolvas);

		return true;

	}

	private function ChangeIdentifier($linein){

		$mezo = explode("\t", $linein);

		$DictName = trim($mezo[0]);
		$Ident = trim($mezo[1]);
		$ret = "";

		if($DictName == "TAIR") {

			$Ident2Replace = trim($mezo[1]);

			$Ident = trim($mezo[5]);			
			$Ident2 = trim($mezo[2]);
			$DictName2 = "TAIR_name";

			if( array_key_exists($Ident, $this->Dictionary[$DictName]) ) {
				foreach ($this->Dictionary[$DictName][$Ident] as $nr => $NewIdent) $ret .= str_replace($Ident2Replace, $NewIdent, $linein);
				return $ret;
			}

			elseif( $Ident == $Ident2 ) return $ret;

			elseif( array_key_exists($Ident2, $this->Dictionary[$DictName2]) ) {

				foreach ($this->Dictionary[$DictName2][$Ident2] as $nr => $NewIdent) {

					if( array_key_exists($NewIdent, $this->Dictionary[$DictName]) ) {

						foreach ($this->Dictionary[$DictName][$NewIdent] as $nr => $NewNewIdent) $ret .= str_replace($Ident2Replace, $NewNewIdent, $linein);
						return $ret;

					}
				}
			}

			else return $ret;
		}

		elseif(! array_key_exists($DictName, $this->Dictionary) ) return "ERROR" . $linein;
		elseif(! $this->Dictionary[$DictName]) return $ret;
		elseif(! array_key_exists($Ident, $this->Dictionary[$DictName]) ) return $ret;
		else {
			foreach ($this->Dictionary[$DictName][$Ident] as $nr => $NewIdent) $ret .= str_replace($Ident, $NewIdent, $linein);
			return $ret;
		}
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
<?php print nl2br($process->return); ?>
</div>
</body>
</html>
