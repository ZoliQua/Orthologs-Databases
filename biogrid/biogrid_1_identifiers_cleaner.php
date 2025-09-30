<?php

/* (c) Dúl Zoltán 2012, 2014, 2015 */
/* BioGrid Handler - IDENTIFIERS (1) file cleaner */


include_once("biogrid__includer.php");

$time = new TimR();

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class FajlCleanerIdent extends FajlCleaner {

	public function __construct($fajl_source){

		$this->fajl_name = "db_biogrid_identifiers_processed";
		$this->kiirfajl = $this->f1 . self::generateFileName( $this->f1 );
		$fajl = $this->f1 . $fajl_source;

		$fajl_beolvas = self::FajlBeolvas($fajl,"r");

		$sor = 0;
		$printelni = "";

		while (($sor_tartalom = fgets($fajl_beolvas)) !== false) {

			$sor++;

			if ( empty($sor_tartalom) OR $sor < 30) continue;

			$mezo = explode("\t", $sor_tartalom);
			$ident = trim($mezo[2]);

			if(count($mezo) < 3 OR !in_array(trim($mezo[3]), $this->faj)) continue;
			if($ident == "SWISSPROT" OR $ident == "TREMBL" OR $ident == "SWISS-PROT" OR $ident == "UNIPROT-ACCESSION" OR $ident == "UNIPROTKB" OR $ident == "UNIPROT") {

				if($ident == "SWISS-PROT") $sor_tartalom = str_replace("SWISS-PROT", "SWISSPROT", $sor_tartalom);
				$printelni .= trim($sor_tartalom) . PHP_EOL;

			}

			if( ($sor % 5000) == 0){
				self::FajlKiir($printelni);
				$printelni = "";
			}

		}

		$this->message[] = "I read from '".$fajl."' file <B>" . $sor . "</B> lines.<BR>";

		self::FajlKiir($printelni);
		$printelni = "";

		fclose($fajl_beolvas);

		$this->message[] = "File has been processed.";
		$this->sorsz = $sor;

		return $sor;
	}
}	

$fajl_source = "BIOGRID-IDENTIFIERS-3.4.125.tab.txt";

$beolv = new FajlCleanerIdent($fajl_source);

print "BioGRID IDENTIFIERS QUERY<BR><BR>\n";
print $beolv->Messager();
print $time->End();

?>
</body>
</html>