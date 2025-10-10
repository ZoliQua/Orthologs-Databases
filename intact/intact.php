<?php

/* (c) Dúl Zoltán 2012, 2015 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class FajlCleaner {

	private $szetszed1 = "\n";
	private $szetszed2 = "\r";
	private $f1 = "source/";
	private $f2 = "output/";
	private $kiirfajl = "";
	private $kiirfajl_beolvasva = false;
	private $cleaner = array("psi-mi:", "intact:", "uniprotkb:", "taxid:", "interpro:", "mint:", "function:", "comment:", "figure legend:", "intact-crc:", "rogid:", "pubmed:", "go:");
	private $cleaner_faj = array("9606(human)|9606(Homo sapiens)" => 9606, 
		"559292(yeast)|559292(\"Saccharomyces cerevisiae (strain ATCC 204508 / S288c)\")" => 559292, 
		"284812(schpo)|284812(\"Schizosaccharomyces pombe (strain ATCC 38366 / 972)\")" => 4896,
		"6239(caeel)|6239(Caenorhabditis elegans)" => 6239, 
		"7955(danre)|7955(\"Danio rerio (Zebrafish)\")" => 7955,  
		"3702(arath)|3702(\"Arabidopsis thaliana (Mouse-ear cress)\")" => 3702, 
		"7227(drome)|7227(\"Drosophila melanogaster (Fruit fly)\")" => 7227);
	
	public $sorsz = 0;
	private $ext = ".txt";
	public $message = "";

	public function FajlCleaner($fajl_source){

		$this->kiirfajl = $this->f2 . self::generateFileName( $this->f2 );
		$fajl = $this->f1 . $fajl_source;

		$hiba = "";

		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajl . "</b> fájlt hozzáadásra!";
		
		if($hiba != "") die($hiba);
		
		/* FAJL BEOLVAS */

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);

		$sor = 0;

		foreach ($ujsor as $sor_id => $sor_tartalom) {

			$sor++;
			if ( empty($sor_tartalom) ) continue;

			$replaced_sor = str_replace($this->cleaner, "", $sor_tartalom);

			foreach ($this->cleaner_faj as $ezt => $erre) $replaced_sor = str_replace($ezt, $erre, $replaced_sor);

			$replaced_sor .= "\n";

			$mezo = explode("\t", $replaced_sor);
			$mezo[0] = substr(trim($mezo[0]), 0, 6);
			$mezo[1] = substr(trim($mezo[1]), 0, 6);

			if(strpos($mezo[0], "-") OR strpos($mezo[1], "-") OR strpos($mezo[0], "ensem") OR strpos($mezo[1], "ensem")) continue; 
			$this_sor = $mezo[0] . "\t" . $mezo[1] . "\t" . trim($mezo[8]) . "\t";

			if( strpos($replaced_sor, "4896\t4896") ) self::FajlKiir($this_sor . "4896\n"); // SP
			elseif( strpos($replaced_sor, "9606\t9606") ) self::FajlKiir($this_sor . "9606\n"); // HS
			elseif( strpos($replaced_sor, "559292\t559292") ) self::FajlKiir($this_sor . "559292\n"); // SC
			elseif( strpos($replaced_sor, "3702\t3702") ) self::FajlKiir($this_sor . "3702\n"); // AT
			elseif( strpos($replaced_sor, "7227\t7227") ) self::FajlKiir($this_sor . "7227\n"); // DM

			elseif( strpos($replaced_sor, "6239\t6239") ) self::FajlKiir($this_sor . "6239\n"); // CE
			elseif( strpos($replaced_sor, "7955\t7955") ) self::FajlKiir($this_sor . "7955\n"); // DR
			
			//$mezo = explode("\t", $sor_tartalom);

			//self::FajlKiir($replaced_sor);		
		}

		fclose($fajl_beolvas);
		$this->message .= "I read from '".$fajl."' file <B>$sor</B> lines.<BR>\n";

		$this->sorsz = $sor;

		return $sor;
	}

	public function FajlKiir($mitirjunk){

		fwrite($this->kiirfajl_beolvasva, $mitirjunk);
		return true;
	}

	private function generateFileName( $folder, $length = 10 ) {

		$dateToday = date("ymd_Him");
 		$randomNumber = rand(10,99);

	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';

	    for ($i = 0; $i < $length; $i++) $randomString .= $characters[rand(0, strlen($characters) - 1)];

	    $randomString = "QUERY" . "_" . $dateToday . "_" . $randomString . $this->ext;
		$fajlname = $folder . $randomString;

		$fajlname = $folder . "intact_processed" . $this->ext;

		$hiba = "";
		$fajl_beolvas = fopen($fajlname,"w+");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $fajlname . "</b> fájlt hozzáadásra!";
		
		if($hiba != "") die($hiba);
		$this->kiirfajl_beolvasva = $fajl_beolvas;

	    return $fajlname;
	}

}	

$fajl_source = "intact.txt";

$beolv = new FajlCleaner($fajl_source);

print $beolv->sorsz . " sort olvastam be.";

?>
</body>
</html>