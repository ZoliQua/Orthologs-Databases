<?php

/* (c) Dúl Zoltán 2012, 2014, 2015 */
/* BioGrid Handler - INTERACT (2) file cleaner */

include_once("biogrid__includer.php");

$time = new TimR();

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

class FajlCleanerInteract extends FajlCleaner {

	public function __construct($fajl_source){

		$this->fajl_name = "db_biogrid_processed";
		self::FajlCleaner($fajl_source);

		$ujsor = $this->ujsor;
		$sor = 0;

		foreach ($ujsor as $sor_id => $sor_tartalom) {

			$sor++;
			if ( empty($sor_tartalom) ) continue;

			$replaced_sor = $sor_tartalom;

			$mezo = explode("\t", $replaced_sor);
			$this_sor = $mezo[3] . "\t" . $mezo[4] . "\t" . trim($mezo[7]) . "\t" . trim($mezo[8]) . "\t" . trim($mezo[12]) . "\t". trim($mezo[17]) . "\t" . trim($mezo[14]) . "\t";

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

		$this->message[] = "File '".$this->fajl_name."' has been created & processed.";
		$this->sorsz = $sor;

		return $sor;
	}
}	

$fajl_source = "BIOGRID-ALL-3.4.125.tab2.txt";

$beolv = new FajlCleanerInteract($fajl_source);

print "BioGRID INTERACT CLEANER QUERY<BR><BR>\n";
print $beolv->Messager();
print $time->End();

?>
</body>
</html>