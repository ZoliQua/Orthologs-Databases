<?php 

/* (c) Zoltán Dul 2015 */
/* Gene Ontology Query */

$time_start = microtime(true);

include_once("mysql.php");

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

	public function FajlBeolvas($time_start, $MySQLiLink) {

		$faj = array();
		$faj["at"] = array("lil" => "AT", "mid" => "A.thaliana", "long" => "Arabidopsis thaliana", "taxid" => "3702");
		$faj["ce"] = array("lil" => "CE", "mid" => "C.elegans", "long" => "Caenorhabditis elegans", "taxid" => "6239");
		$faj["dm"] = array("lil" => "DM", "mid" => "D.melanogaster", "long" => "Drosophila melanogaster", "taxid" => "7227");
		$faj["dr"] = array("lil" => "DR", "mid" => "D.rerio", "long" => "Danio rerio", "taxid" => "7955");
		$faj["hs"] = array("lil" => "HS", "mid" => "H.sapiens", "long" => "Homo sapiens", "taxid" => "9606");
		$faj["sc"] = array("lil" => "SC", "mid" => "S.cerevisiae", "long" => "Saccharomyces cerevisiae", "taxid" => "559292");
		$faj["sp"] = array("lil" => "SP", "mid" => "S.pombe", "long" => "Schizosaccharomyces pombe", "taxid" => "4896");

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

		$SQL =  "SELECT
			 dbxref.xref_dbname AS db_name,
			 dbxref.xref_key AS gene_acc,
			 gene_product.symbol AS gene_symbol,
			 child.acc AS term_acc,
			 child.name AS term_name,
			 gene_product.full_name AS gene_full_name,
			 species.ncbi_taxa_id AS taxid,
			 term.acc AS superterm_acc,
			 term.name AS superterm_name
			FROM term
			 INNER JOIN graph_path ON (term.id=graph_path.term1_id)
			 INNER JOIN association ON (graph_path.term2_id=association.term_id)
			 INNER JOIN gene_product ON (association.gene_product_id=gene_product.id)
			 INNER JOIN species ON (gene_product.species_id=species.id)
			 INNER JOIN dbxref ON (gene_product.dbxref_id=dbxref.id)
			 INNER JOIN term AS child ON (association.term_id=child.id)
			WHERE
			 term.acc = 'CHG_ME'
			 AND
			  species.ncbi_taxa_id IN (3702, 6239, 7227, 7955, 9606, 559292, 4896);";

		$hiba = "";
		$this->filename = "GO_merged_" . date("Ymd-His")."_proteinlist.tsv";
		$this->kiirfajl = self::FajlOpen($this->f2);

		$checkBackArray = array();

		$GOs = array('GO:0051726', 'GO:0000910', 'GO:0007163', 'GO:0000902', 'GO:0008361', 'GO:0000003', 'GO:0002376', 'GO:0003013', 'GO:0005975', 'GO:0006091', 'GO:0006259', 'GO:0006397', 'GO:0006399', 'GO:0006412', 'GO:0006457', 'GO:0006461', 'GO:0006464', 'GO:0006520', 'GO:0006605', 'GO:0006629', 'GO:0006790', 'GO:0006810', 'GO:0006913', 'GO:0006914', 'GO:0006950', 'GO:0007005', 'GO:0007009', 'GO:0007010', 'GO:0007034', 'GO:0007049', 'GO:0007059', 'GO:0007067', 'GO:0007155', 'GO:0007165', 'GO:0007267', 'GO:0007568', 'GO:0008150', 'GO:0008219', 'GO:0008283', 'GO:0009056', 'GO:0009058', 'GO:0009790', 'GO:0015979', 'GO:0016192', 'GO:0019748', 'GO:0021700', 'GO:0022607', 'GO:0022618', 'GO:0030154', 'GO:0030198', 'GO:0030705', 'GO:0032196', 'GO:0034330', 'GO:0034641', 'GO:0034655', 'GO:0040007', 'GO:0040011', 'GO:0042254', 'GO:0042592', 'GO:0043473', 'GO:0044281', 'GO:0044403', 'GO:0048646', 'GO:0048856', 'GO:0048870', 'GO:0050877', 'GO:0051186', 'GO:0051276', 'GO:0051301', 'GO:0051604', 'GO:0055085', 'GO:0061024', 'GO:0065003', 'GO:0071554', 'GO:0071941');

		// $GOs = array('GO:0051726', 'GO:0000910'); // test short array

		foreach ($GOs as $id => $go) { 
			
			$thisSQL = str_replace("CHG_ME", $go, $SQL);

			if ($mySQL_Result = mysqli_query($MySQLiLink, $thisSQL)) {

			    $row_count = 0;

			    while ($row = $mySQL_Result->fetch_assoc()) {

			    	// unique rows only
			    	$checkBackString = $row["gene_acc"] . "_" . $row["term_acc"] . "_" . $row["superterm_acc"];

			    	if( array_key_exists($checkBackString, $checkBackArray)) continue;
			    	else $checkBackArray[$checkBackString] = true;
			        
			        // all IDs mapping to UniProtKB IDs
			    	$this->output .= self::TaxidChanger(self::ChangeIdentifier($row));
			
					// counting
					$row_count++;

					// Output the file in every 300 lines
					if($row_count % 300 == 0) self::WriteThisOut();
			    }

			    // Write out the remnants 
			    self::WriteThisOut();

			    // Print stat
				$this->return .= "<B>" . $row_count. " (". mysqli_num_rows($mySQL_Result) .")</B> has been written out. Limit $go.<BR>";

			    mysqli_free_result($mySQL_Result);
			
			}

		}

		self::TimeEnd($time_start);

		return true;
	}

	private function TaxidChanger($linein) {

		$tax = array();
		$tax["3702"] = "A.thaliana";
		$tax["6239"] = "C.elegans";
		$tax["7227"] = "D.melanogaster";
		$tax["7955"] = "D.rerio";
		$tax["9606"] = "H.sapiens";
		$tax["559292"] = "S.cerevisiae";
		$tax["4896"] = "S.pombe";

		$changer = $linein;

		foreach ($tax as $taxID => $faj_name) {
			$changer = str_replace("\t$taxID\t", "\t$faj_name\t", $changer);
		}

		return $changer;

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

		$NewLinein = implode("\t", $linein) . "\n";

		$DictName = $linein["db_name"];
		$Ident = $linein["gene_acc"];;
		$ret = "";

		if($DictName == "TAIR") {

			$Ident2Replace = $linein["gene_acc"];

			$Ident = $linein["gene_full_name"];			
			$Ident2 = $linein["gene_symbol"];
			$DictName2 = "TAIR_name";

			if( array_key_exists($Ident, $this->Dictionary[$DictName]) ) {
				foreach ($this->Dictionary[$DictName][$Ident] as $nr => $NewIdent) $ret .= str_replace($Ident2Replace, $NewIdent, $NewLinein );
				return $ret;
			}

			elseif( $Ident == $Ident2 ) return $ret;

			elseif( array_key_exists($Ident2, $this->Dictionary[$DictName2]) ) {

				foreach ($this->Dictionary[$DictName2][$Ident2] as $nr => $NewIdent) {

					if( array_key_exists($NewIdent, $this->Dictionary[$DictName]) ) {

						foreach ($this->Dictionary[$DictName][$NewIdent] as $nr => $NewNewIdent) $ret .= str_replace($Ident2Replace, $NewNewIdent, $NewLinein );
						return $ret;

					}
				}
			}

			else return $ret;
		}

		elseif(! array_key_exists($DictName, $this->Dictionary) ) return $ret; // return "ERROR0-" . $NewLinein ;
		elseif(! $this->Dictionary[$DictName]) return $NewLinein;
		elseif(! array_key_exists($Ident, $this->Dictionary[$DictName]) ) return $ret;
		else {
			foreach ($this->Dictionary[$DictName][$Ident] as $nr => $NewIdent) $ret .= str_replace($Ident, $NewIdent, $NewLinein );
			return $ret;
		}
	}

	private function WriteThisOut($last = false){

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

$process = new FajlBeolvas($time_start, $MySQLiLink);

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
