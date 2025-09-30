<?php

/* (c) Dúl Zoltán 2012, 2014, 2015 */
/* BioGrid Handler - IDENTIFIERS (1) file cleaner */

ini_set('auto_detect_line_endings', true);

include_once("biogrid__includer.php");

$time = new TimR();

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class Mitcsin extends FajlCleaner {

	public function __construct($fajl_source, $fajl2_source){

		$this->fajl_name = "db_biogrid_identifiers_processed";
		$this->kiirfajl = $this->f1 . self::generateFileName( $this->f1 );

		$fajl = $this->f1 . $fajl2_source;
		$fajl_beolvas = self::FajlBeolvas($fajl,"r");

		$mitcsin = array();

		while (($sor_tartalom = fgets($fajl_beolvas)) !== false) {

			//if ( empty($sor_tartalom)) continue;

			$mezo = explode("\t", $sor_tartalom);

			$uniprot = trim($mezo[0]);
			$mit = substr(trim($mezo[1]), 0, -1);

			if($mit == "Deleted") $mitcsin[$uniprot] = "Deleted";
			elseif(strpos($mit, "Merged into") !== false) $mitcsin[$uniprot] = str_replace("Merged into ", "", $mit);
			elseif(strpos($mit, "Demerged into") !== false) {
				$mit = str_replace("Demerged into ", "", $mit);
				$ps = explode(" and ", $mit);
				$mitcsin[$uniprot] = $ps;

			}
			//else $mitcsin[$uniprot] = $mit;

		}

		fclose($fajl_beolvas);

		$fajl = $this->f1 . $fajl_source;
		$fajl_beolvas = self::FajlBeolvas($fajl,"r");

		$sor = 0;
		$sorok = array();

		$printelni = "";

		while (($sor_tartalom = fgets($fajl_beolvas)) !== false) {

			$sor++;

			if ( empty($sor_tartalom)) continue;

			$mezo = explode("\t", $sor_tartalom);
			$sorok[trim($mezo[1])] = trim($sor_tartalom);
		}

		$this->message[] = "I read from '".$fajl."' file <B>" . $sor . "</B> lines.<BR>";

		foreach ($sorok as $uniprot => $sor_tt) {

			if(array_key_exists($uniprot, $mitcsin)) {

				if($mitcsin[$uniprot] == "Deleted") continue;
				elseif(count($mitcsin[$uniprot]) == 1) {

					if(array_key_exists($mitcsin[$uniprot], $sorok)) continue;
					else $printelni .= str_replace($uniprot, $mitcsin[$uniprot], $sor_tt) . PHP_EOL;

				}
				elseif (count($mitcsin[$uniprot]) == 2){

					if(! array_key_exists($mitcsin[$uniprot][0], $sorok)) $printelni .= str_replace($uniprot, $mitcsin[$uniprot][0], $sor_tt) . PHP_EOL;
					if(! array_key_exists($mitcsin[$uniprot][1], $sorok)) $printelni .= str_replace($uniprot, $mitcsin[$uniprot][1], $sor_tt) . PHP_EOL;

				}

			}

			else $printelni .= $sor_tt . PHP_EOL;
		}

		self::FajlKiir($printelni);
		$printelni = "";

		fclose($fajl_beolvas);

		$this->message[] = "File has been processed.";
		$this->sorsz = $sor;

		return $sor;
	}
}	

$fajl_source = "db_biogrid_identifiers_long_processed.txt";
$fajl2_source = "uniprot_identifiers_update20150616.tsv";

$mitcsin = new Mitcsin($fajl_source, $fajl2_source);

print "BioGRID IDENTIFIERS QUERY<BR><BR>\n";
print $beolv->Messager();
print $time->End();

?>
</body>
</html>