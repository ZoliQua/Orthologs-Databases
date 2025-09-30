<?php

/* (c) Dúl Zoltán 2012, 2014, 2015 */
/* BioGrid Handler - IDENTIFIERS (1) file cleaner */

ini_set('auto_detect_line_endings', true);

include_once("biogrid__includer.php");

$time = new TimR();

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class Mitcsin extends FajlCleaner {

	public function __construct($fajl_source){

		$this->fajl_name = "uniprot_cleaned";
		$this->kiirfajl = $this->f1 . self::generateFileName( $this->f1 );

		$fajl = $this->f1 . $fajl_source;
		$fajl_beolvas = self::FajlBeolvas($fajl,"r");

		$mitcsin = array();
		$sorok = array();
		$sor = 0;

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
			
			$sorok[$uniprot] = trim($sor_tartalom);

		}

		fclose($fajl_beolvas);

		$printelni = "";

		foreach ($sorok as $uniprot => $sor_tt) {

			$sor++;

			if(array_key_exists($uniprot, $mitcsin)) {

				if($mitcsin[$uniprot] == "Deleted") continue;
				elseif(count($mitcsin[$uniprot]) == 1) {

					if(array_key_exists($mitcsin[$uniprot], $sorok)) continue;
					else $printelni .= $mitcsin[$uniprot] . PHP_EOL;

				}
				elseif (count($mitcsin[$uniprot]) == 2){

					if(! array_key_exists($mitcsin[$uniprot][0], $sorok)) $printelni .= $mitcsin[$uniprot] . PHP_EOL;
					if(! array_key_exists($mitcsin[$uniprot][1], $sorok)) $printelni .= $mitcsin[$uniprot] . PHP_EOL;

				}

			}

			else $printelni .= $sor_tt . PHP_EOL;
		}

		self::FajlKiir($printelni);
		$printelni = "";

		$this->message[] = "File has been processed.";
		$this->sorsz = $sor;

		return $sor;
	}
}	

$fajl_source = "uniprot2Bcleaned.txt";

$mitcsin = new Mitcsin($fajl_source);

print "BioGRID IDENTIFIERS QUERY<BR><BR>\n";
print $beolv->Messager();
print $time->End();

?>
</body>
</html>