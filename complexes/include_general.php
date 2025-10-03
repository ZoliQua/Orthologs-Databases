<HTML><?php

/* (c) Zoltán Dul 2015 */
/* Complexes Hanlder */
/* File (0) include general */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* folder names */

$f1 = "source/";
$f2 = "mappings/";
$f3 = "output/";

/* Classes */

class QuerySummarizer {

	private $time_start_micro = 0;
	private $time_start_date = "";
	private $time_end = 0;
	public $MoreTextInfo = "";

	public function QuerySummarizer($start_time = false) {

		if(! $start_time) $this->time_start_micro = microtime(true);
		else $this->time_start_micro = $start_time;
		$this->time_start_date = date("Y.m.d H:i:s");

		return true;
	}

	public function End() {

		$this->time_end = microtime(true);
		$exection_time = $this->time_end - $this->time_start_micro;

		return self::ExactTime($exection_time);
	}

	public function AddText($TextToAdd){ 

		$this->MoreTextInfo .= $TextToAdd . "<BR>\n";

		return true;
	}

	private function ExactTime($exection_time) {

		$hours = (int) ($exection_time / 3600);
		$minutes = ( (int) ($exection_time / 60) ) - ($hours * 60);
		$seconds = $exection_time - ( ( $hours * 3600 ) + ( $minutes * 60 ) );

		$txt = "<BR>\n\n";
		$txt .= "<div class=\"greenbox-summary\">\n";
		$txt .= "<div class=\"summary-text\">QUERY SUMMARY</div>\n<BR><BR>\n";
		$txt .= "Execution time is: ";
		$txt .= "<B>" . $hours . "</B> hours <B>" . $minutes . "</B> minutes and <B>" . substr($seconds, 0, 5) . "</B> seconds. [" . $exection_time . "]<BR>\n";
		$txt .= "Start Time: <B>" . $this->time_start_date . "</B><BR>\n";
		$txt .= "End Time: <B>" . date("Y.m.d H:i:s") . "</B><BR><BR>";
		$txt .= $this->MoreTextInfo;
		$txt .= "<BR><BR>\n<div class=\"summary-text\">QUERY SUMMARY</div>\n";
		$txt .= "</div>\n\n";

		return $txt;
	}
}

$time = new QuerySummarizer();


?></html>