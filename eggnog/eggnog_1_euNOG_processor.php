<?php

/* (c) Dúl Zoltán 2012 */
/* ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

$time_start = microtime(true);

?><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /></head><body><?php

/* Kézzel az összes fájl behívása */

	$taxIDs = array("3702" => "AT", "6239" => "CE", "7227" => "DM", "7955" => "DR", "9606" => "HS", "4932" => "SC", "4896" => "SP");
	
	// $taxIDs = array( "511145" => "EC", "300852" => "TT" );


	// E. Coli all strains
	// $coli = array("866768","216592","358709","670904","670905","670888","670897","670892","362663","344610","585055","525281","1004153","655817","405955","481805","413997","550672","550676","550677","469008","595496","199310","536056","340186","656372","670894","656374","340185","331111","550687","945434","585397","670893","316401","656379","656380","656383","656388","656390","656393","656404","656408","656414","331112","585034","585057","714962","595495","591946","670890","656417","656419","656420","679207","749536","749539","679206","679205","679204","749541","749542","749529","749530","796392","679202","1033813","753642","585395","1042803","1048254","585396","574521","926027","926028","997825","941435","444449","444448","444453","444450","444451","444447","478004","478005","478008","155864","637388","926026","926032","386585","544404","502346","573235","926029","701177","1048689","926030","1072459","685038","1001989","670899","585035","409438","431946","439855","754082","885275","885276","316385","511145","316407","656429","656437","656440","656443","656444","656449","869729","585056","696406","364106","566546","1068608");

	// T. thermus all strains
	// $thermus = array("262724" => "TT", "300852" => "TT", "762633" => "TT");

	$hiba = "";
	$szetszed1 = "\n";
	$szetszed2 = "\r";

	$f1 = "source/";
	$f2 = "output/";
	$f3 = "mappings/";

	$fajl1 = "euNOG.members.tsv";
	$fajl2 = "euNOG.members.processed.tsv";
	
	$fajl_beolvas = fopen($f1.$fajl1, "r");
	if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl1 . "</b> fájlt hozzáadásra!";

	$fajl_beolvas2 = fopen($f1.$fajl2 ,"w+");
	if(!$fajl_beolvas2) $hiba .= "Nem tudtam beolvasni a 1. <b>" . $f1.$fajl2 . "</b> fájlt hozzáadásra!";
	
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
			$group_id = trim($mezo[1]);
			$members = explode(",", trim($mezo[5]));

			foreach ($members as $num => $member) {
				$membs = explode(".", $member);
				if(! array_key_exists($membs[0], $taxIDs) ) continue;

				$processed .= $group_id . "\t" . $member . "\n";
				$sor2++;
			}

			if( $sor % 1000 == 0) {

		 		fwrite($fajl_beolvas2, $processed);
		 		$processed = "";

		 	}

		}	
	}

	fclose($fajl_beolvas);


fwrite($fajl_beolvas2, $processed);

print "</textarea>\n<BR>";
print "Processed: <B>$sor</B> <BR>\n";
print "Written: <B>$sor2</B> <BR>\n";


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