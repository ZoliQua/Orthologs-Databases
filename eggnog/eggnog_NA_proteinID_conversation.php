<?php

/* (c) Dúl Zoltán 2015 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

$time_start = microtime(true);

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

/* Kézzel az összes fájl behívása */

	$taxIDs = array("3702" => "AT", "6239" => "CE", "7227" => "DM", "7955" => "DR", "9606" => "HS", "4932" => "SC", "4896" => "SP", "866768" => "EC", "216592" => "EC", "358709" => "EC", "670904" => "EC", "670905" => "EC", "670888" => "EC", "670897" => "EC", "670892" => "EC", "362663" => "EC", "344610" => "EC", "585055" => "EC", "525281" => "EC", "1004153" => "EC", "655817" => "EC", "405955" => "EC", "481805" => "EC", "413997" => "EC", "550672" => "EC", "550676" => "EC", "550677" => "EC", "469008" => "EC", "595496" => "EC", "199310" => "EC", "536056" => "EC", "340186" => "EC", "656372" => "EC", "670894" => "EC", "656374" => "EC", "340185" => "EC", "331111" => "EC", "550687" => "EC", "945434" => "EC", "585397" => "EC", "670893" => "EC", "316401" => "EC", "656379" => "EC", "656380" => "EC", "656383" => "EC", "656388" => "EC", "656390" => "EC", "656393" => "EC", "656404" => "EC", "656408" => "EC", "656414" => "EC", "331112" => "EC", "585034" => "EC", "585057" => "EC", "714962" => "EC", "595495" => "EC", "591946" => "EC", "670890" => "EC", "656417" => "EC", "656419" => "EC", "656420" => "EC", "679207" => "EC", "749536" => "EC", "749539" => "EC", "679206" => "EC", "679205" => "EC", "679204" => "EC", "749541" => "EC", "749542" => "EC", "749529" => "EC", "749530" => "EC", "796392" => "EC", "679202" => "EC", "1033813" => "EC", "753642" => "EC", "585395" => "EC", "1042803" => "EC", "1048254" => "EC", "585396" => "EC", "574521" => "EC", "926027" => "EC", "926028" => "EC", "997825" => "EC", "941435" => "EC", "444449" => "EC", "444448" => "EC", "444453" => "EC", "444450" => "EC", "444451" => "EC", "444447" => "EC", "478004" => "EC", "478005" => "EC", "478008" => "EC", "155864" => "EC", "637388" => "EC", "926026" => "EC", "926032" => "EC", "386585" => "EC", "544404" => "EC", "502346" => "EC", "573235" => "EC", "926029" => "EC", "701177" => "EC", "1048689" => "EC", "926030" => "EC", "1072459" => "EC", "685038" => "EC", "1001989" => "EC", "670899" => "EC", "585035" => "EC", "409438" => "EC", "431946" => "EC", "439855" => "EC", "754082" => "EC", "885275" => "EC", "885276" => "EC", "316385" => "EC", "511145" => "EC", "316407" => "EC", "656429" => "EC", "656437" => "EC", "656440" => "EC", "656443" => "EC", "656444" => "EC", "656449" => "EC", "869729" => "EC", "585056" => "EC", "696406" => "EC", "364106" => "EC", "566546" => "EC", "1068608" => "EC", "262724" => "TT", "300852" => "TT", "762633" => "TT");
	$zokni = array();
	
	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";

	$f1 = "source/";
	$f2 = "output/";
	$f3 = "mappings/";

	$fajl1 = "eggnog4.protein_id_conversion.tsv";
	$fajl2 = "eggnog4.protein_id_conversion.processed.tsv";
	
	$fajl_beolvas = fopen($f1.$fajl1, "r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1 . $fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($f1.$fajl2 ,"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 2. <b>" . $f1 . $fajl2 . "</b> fájlt hozzáadásra!";
	
	if($hiba != "") die($hiba);

	// FILE PROCESS

	$separator = "\t";

	$fajl_tartalom = fread($fajl_beolvas, filesize($f1.$fajl1));
	$ujsor = explode($szetszed1, $fajl_tartalom);
	if(count($ujsor) < 3 ) $ujsor = explode($szetszed2, $fajl_tartalom);
	
	$sor = 0;
	$sor2 = 0;
	$processed = "";
	
	foreach ($ujsor as $sor_id => $sor_tartalom) {
				
		if ( empty($sor_tartalom) ) continue;
		else {		

			$sor++; 
			$mezo = explode($separator, $sor_tartalom);

			$zokni[trim($mezo[0])] = "OK";

			if(! array_key_exists(trim($mezo[0]), $taxIDs) ) continue;

			$sor2++;

			$processed .= $sor_tartalom . "\n";

			if( $sor % 1000 == 0) {

		 		fwrite($fajl_beolvas2, $processed);
		 		$processed = "";

		 	}

		}	
	}

	fclose($fajl_beolvas);


fwrite($fajl_beolvas2, $processed);

print_r($zokni);

print "</textarea>\n<BR>";

print "Read lines count: <B>$sor</B> <BR>\n";
print "Written lines count: <B>$sor2</B> ";

//GAME OVER
	$time_end = microtime(true);
	$exection_time = $time_end - $time_start;

	$hours = (int) ($exection_time / 3600);
	$minutes = ( (int) ($exection_time / 60) ) - ($hours * 60);
	$seconds = $exection_time - ( ( $hours * 3600 ) + ( $minutes * 60 ) );

	$txt = $hours . " hours " . $minutes . " minutes and " . substr($seconds, 0, 5) . " seconds. [" . $exection_time . "]";

print "<BR><BR>" .$txt;

?>

</body>
</html>