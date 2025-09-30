<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

/* Kézzel az összes fájl behívása */
print "<textarea>\n";

	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";

	$fajl1 = "sizemut_drosophila_bjorklund_merged.csv";

	$fajl_beolvas = fopen($fajl1,"r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl1 ."</b> fájlt (lekérő) hozzáadásra!";

	if($hiba != "") die($hiba);

	$fajl_tartalom = fread($fajl_beolvas, filesize($fajl1));
	$ujsor = explode($szetszed1, $fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2, $fajl_tartalom);
	
	$lekeres_lista = array();
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
				
		if ( empty($sor_tartalom) ) continue;
		else {

			$mezo = explode(";", $sor_tartalom);

			$mit = trim($mezo[0]);
			$nev = trim($mezo[1]);

			if(! array_key_exists($mit, $lekeres_lista)) $lekeres_lista[$mit] = array($nev);
			else $lekeres_lista[$mit][] = $nev;

		}	
	}
	fclose($fajl_beolvas);

	foreach ($lekeres_lista as $key => $arri) {

		print $key . ";";

		$pp = "";

		foreach ($arri as $n => $tipusok) $pp .= $tipusok . ", ";

		print substr($pp, 0, -2) . "\n";
		
	}
	 

print "</textarea>\n<BR>";
print "Kiirva: <B>$sor</B>! :)";
?>

</body>
</html>