<?php

/* (c) Dúl Zoltán 2012, 2014, 2015 */
/* BioGrid Handler - IDENTIFIERS (1) file cleaner */

ini_set('auto_detect_line_endings', true);

include_once("biogrid__includer.php");

$time = new TimR();

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class Mitcsin extends FajlCleaner {

	public function __construct($fajl_source){

		$this->fajl_name = "ce_processed.csv";
		$this->kiirfajl = $this->f1 . self::generateFileName( $this->f1 );

		$fajl = $this->f1 . $fajl_source;
		$fajl_beolvas = self::FajlBeolvas($fajl,"r");

		$mitcsin = array();
		$printelni = "";
		$sor = 0;

		while (($sor_tartalom = fgets($fajl_beolvas)) !== false) {

			//if ( empty($sor_tartalom)) continue;

			$mezo = explode("\t", $sor_tartalom);

			if(strpos(trim($mezo[0]), ",") !== false) {

				$vesszok = explode(",", trim($mezo[0]));

				foreach ($vesszok as $key => $val) {
					$printelni .= trim($val) . ";" . trim($mezo[1]) . "\n";
				}


			}

			else $printelni .= trim($mezo[0]) . ";" . trim($mezo[1]) . "\n";

			$sor++;

			if($sor % 5000 == 0) {

				self::FajlKiir($printelni);
				$printelni = "";			}



		}

		fclose($fajl_beolvas);

		self::FajlKiir($printelni);
		$printelni = "";

		$this->message[] = "File has been processed.";
		$this->sorsz = $sor;

		return $sor;
	}
}	

$fajl_source = "dr_wormbase.tsv";

$mitcsin = new Mitcsin($fajl_source);

print "BioGRID IDENTIFIERS QUERY<BR><BR>\n";
print $beolv->Messager();
print $time->End();

?>
</body>
</html>