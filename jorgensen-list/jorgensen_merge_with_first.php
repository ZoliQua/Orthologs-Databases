<?php

/* (c) Dúl Zoltán 2013 */
/* BIOGRID ADATBÁZISOKBÓL LEKÉRŐ adott ID alapján */
/* Hibák mutatása és futési  php beállítása */

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');

/* Kézzel öszeállított keresési lista behívása */
	
	$fajl1a = "s.cerevisiae-jorgensen-final-list.csv";
	$fajl1b = "s.cerevisiae-moretto-final-list.csv";
	$fajl1c = "s.cerevisiae-merged-deg2.csv";
	$fajl2 = "map-uniprot-to-jorgensen-deg2.csv";
	$fajl3 = "map-entrez-to-uniprot-deg2.csv";

	// array("YCR061W", "YCR062W")
	$unips_array = array("P18409" => "YAL010C","P31383" => "YAL016W","P31384" => "YAL021C","P39730" => "YAL035W","P13365" => "YAL040C","P11433" => "YAL041W","P39723" => "YAL047C","P38210" => "YBL006C","P38205" => "YBL024W","P28274" => "YBL039C","P34217" => "YBL051C","P27999" => "YGL070C","P34223" => "YBL058W","P0CX39" => "YBL072C","P0CX41" => "YBL087C","P25046" => "YBL093C","P38173" => "YBL094C","P07251" => "YBL099W","P24583" => "YBL105C","P38218" => "YBR022W","P23833" => "YBR037C","P38248" => "YBR078W","P35177" => "YBR081C","P0CX82" => "YBR084C","P0CX83" => "YBR084C","P18238" => "YBR085W","P32830" => "YBR091C","P00635" => "YBR093C","P14922" => "YBR112C","P36531" => "YBR122C","Q00764" => "YBR126C","P38090" => "YBR132C","P20434" => "YBR154C","P33754" => "YBR171W","P38297" => "YBR179C","P0CX38" => "YBR181C","P38303" => "YBR190W","Q3E820" => "YBR196C","Q3E778" => "YBR196C","P29366" => "YBR200W","P38132" => "YBR202W","P33759" => "YBR251W","P38343" => "YBR266C","P36532" => "YBR268W","P38350" => "YBR277C","P27344" => "YBR278W","P38351" => "YBR279W","P18480" => "YBR289W","P25587" => "YCL005W","P25559" => "YCL016C","P25585" => "YCL058C","P25588" => "YCL061C","P25342" => "YCR002C","P25349" => "YCR004C","P25343" => "YCR009C","Q9URQ5" => "YCR020W","P25345" => "YCR024C","P25352" => "YCR025C","P25353" => "YCR026C","P25378" => "YCR027C","P25621" => "YCR028C","P25359" => "YCR035C","P25381" => "YCR045C","P25630" => "YCR050C","P25632" => "YCR052W","P25639" => "YCR061W","P25337" => "YCR063W","P25364" => "YCR065W","P37263" => "YCR087C","P25652" => "YCR087W","P25656" => "YCR094W","P40327" => "YDL007W","P15646" => "YDL014W","Q12008" => "YDL021W","Q12281" => "YDL032W","P50112" => "YDL049C","Q07379" => "YDL057W","P41058" => "YDL061C","Q07410" => "YDL062W","Q07395" => "YDL063C","Q07457" => "YDL074C","P0C2H8" => "YDL075W","Q12690" => "YDL082W","P0CX51" => "YDL083C","P0CX52" => "YDL083C","Q12434" => "YDL135C","P0CX85" => "YDL136W","Q12071" => "YDR027C","Q12176" => "YDR060W","P05756" => "YDR064W","Q12167" => "YDR065W","P32345" => "YDR075W","P32896" => "YDR081C","P38961" => "YDR083W","Q03862" => "YDR101C","Q04598" => "YDR115W","P17629" => "YDR138W","Q03920" => "YDR140W","P50106" => "YDR156W","P46674" => "YDR159W","P42073" => "YDR195W","P07170" => "YDR226W","P50108" => "YDR245W","P39010" => "YDR264C","P32264" => "YDR300C","P21771" => "YDR337W","P10662" => "YDR347W","Q06337" => "YDR359C","P40968" => "YDR364C","Q06405" => "YDR377W","Q06406" => "YDR378C","P02400" => "YDR382W","P34087" => "YDR404C","P32387" => "YDR405W","P87267" => "YDR417C","P87269" => "YDR433W","P0CX55" => "YDR450W","Q03327" => "YDR470C","P51402" => "YDR500C","P32474" => "YDR518W","P87274" => "YDR526C","Q04430" => "YDR531W","Q04431" => "YDR532C","P32629" => "YEL036C","P32617" => "YEL044W","P32611" => "YEL050C","P0CX53" => "YEL054C","P27895" => "YEL061C","P85052" => "YER014C","P10823" => "YER020W","P40025" => "YER037W","P34909" => "YER068W","P21524" => "YER070W","P39965" => "YER087W","P22202" => "YER103W","P25302" => "YER111C","P40072" => "YER116C","P38682" => "YER122C","P39940" => "YER125W","Q01477" => "YER151C","P39952" => "YER154W","P39960" => "YER155C","P33306" => "YER167W","P31115" => "YFL001W","P60010" => "YFL039C","P43586" => "YFR001W","P43588" => "YFR004W","P34756" => "YFR019W","P14724" => "YFR036W","P32496" => "YFR052W","P53197" => "YGL003C","P32767" => "YGL016W","P14120" => "YGL030W","P53187" => "YGL033W","P53178" => "YGL047W","P22149" => "YGL071W","P05737" => "YGL076C","P20447" => "YGL078C","P21827" => "YGL097W","P53140" => "YGL107C","Q01163" => "YGL129C","P0CX44" => "YGL135W","P30775" => "YGL143C","P22147" => "YGL173C","P53087" => "YGL214W","P53084" => "YGL218W","P53082" => "YGL220W","P53063" => "YGL246C","P04807" => "YGL253W","P33411" => "YGR006W","P53223" => "YGR036C","P53236" => "YGR056W","P32914" => "YGR063C","P53240" => "YGR064W","P48363" => "YGR078C","P22204" => "YGR092W","P53260" => "YGR102C","P32585" => "YGR104C","P53265" => "YGR111W","P53269" => "YGR115C","P48237" => "YGR150C","P53288" => "YGR160W","P53292" => "YGR165W","P17891" => "YGR167W","P22438" => "YGR171C","P49723" => "YGR180C","P32905" => "YGR214W","P53307" => "YGR219W","P31334" => "YGR220C","P53323" => "YGR262C","P53325" => "YGR265W","P32527" => "YGR285C","P38689" => "YHL011C","P38755" => "YHR001W","P38758" => "YHR009C","P38705" => "YHR011W","P38711" => "YHR021C","P38768" => "YHR034C","P38788" => "YHR064C","P38789" => "YHR066W","P38714" => "YHR091C","P38844" => "YHR143W","P32904" => "YHR147C","P38853" => "YHR158C","P11792" => "YHR205W","P22804" => "YIL004C","P39002" => "YIL009W","P40552" => "YIL011W","P0CX46" => "YIL018W","P13517" => "YIL034C","P40532" => "YIL040W","P40528" => "YIL047C","P40524" => "YIL054W","P40481" => "YIL110W","P40474" => "YIL121W","P20967" => "YIL125W","P26784" => "YIL133C","P32351" => "YIL154C","Q02256" => "YIR026C","P46962" => "YJL006C","P47061" => "YJL029C","P47051" => "YJL046W","P22353" => "YJL063C","P06105" => "YJL080C","P47028" => "YJL086C","P47026" => "YJL091C","P35208" => "YJL127C","Q3E754" => "YJL136C","P20433" => "YJL140W","P22135" => "YJL180C","P32944" => "YJL187C","O94143" => "YJL188C","P39531" => "YJL204C","P07252" => "YJL209W","P47091" => "YJR018W","P47114" => "YJR054W","P46973" => "YJR055W","P47116" => "YJR059W","P47123" => "YJR074W","P47124" => "YJR075W","P47150" => "YJR113C","P32787" => "YJR144W","P0CX35" => "YJR145C","P33201" => "YKL009W","P36103" => "YKL023W","P35733" => "YKL053W","P35732" => "YKL054C","P34244" => "YKL101W","P14064" => "YKL109W","P14063" => "YKL138C","P34078" => "YKL143W","P36051" => "YKL165C","P36050" => "YKL169C","P35996" => "YKL170W","P05740" => "YKL180W","P36041" => "YKL204W","Q02204" => "YKR006C","P36116" => "YKR020W","P36120" => "YKR024C","Q00246" => "YKR055W","P0C0V8" => "YKR057W","Q07794" => "YLL002W","P41800" => "YLL006W","Q07880" => "YLL044W","P29453" => "YLL045C","Q07915" => "YLR009W","P05748" => "YLR029C","P32849" => "YLR032W","P46654" => "YLR048W","Q12247" => "YLR068W","P25039" => "YLR069C","Q08004" => "YLR074C","Q12500" => "YLR114C","P21192" => "YLR131C","P27801" => "YLR148W","Q06263" => "YLR181C","P09959" => "YLR182W","Q06267" => "YLR184W","P49166" => "YLR185W","P0CX84" => "YDL191W","P52553" => "YLR200W","P32344" => "YLR204W","P53378" => "YLR212C","Q05949" => "YLR226W","P17214" => "YLR233C","P22543" => "YLR240W","Q01662" => "YLR244C","Q06147" => "YLR260W","P0C0X0" => "YLR264W","P22214" => "YLR268W","Q02574" => "YLR288C","P32835" => "YLR293C","Q12349" => "YLR295C","P36523" => "YLR312W","Q06163" => "YLR318W","Q06164" => "YLR320W","O13554" => "YLR322W","P37370" => "YLR337C","O94084" => "YLR338W","Q06488" => "YLR357W","O13565" => "YLR358C","P11325" => "YLR382C","Q06708" => "YLR386W","P35817" => "YLR399C","Q06057" => "YLR402W","P32432" => "YLR403W","Q06697" => "YLR418C","Q06409" => "YLR422W","Q06410" => "YLR423C","P11972" => "YLR452C","P49957" => "YML014W","P07271" => "YML061C","P23248" => "YML063W","Q04511" => "YML088W","Q04493" => "YML094W","P46963" => "YML112W","Q03207" => "YML122C","Q04347" => "YMR014W","P35192" => "YMR021C","P36516" => "YMR024W","Q05080" => "YMR032W","P50110" => "YMR060C","P32832" => "YMR091C","Q03151" => "YMR097C","P38011" => "YMR116C","P54780" => "YMR121C","Q03799" => "YMR158W","Q01649" => "YMR198W","Q03656" => "YMR216C","P0CX23" => "YMR242C","P10174" => "YMR256C","P08468" => "YMR257C","Q03525" => "YMR269W","P48524" => "YMR275C","P22136" => "YMR282C","P32807" => "YMR284W","P12687" => "YNL005C","P04840" => "YNL055C","P53946" => "YNL059C","P40991" => "YNL061W","P25491" => "YNL064C","P32048" => "YNL073W","P53540" => "YNL126W","P17555" => "YNL138W","P53552" => "YNL139C","P53904" => "YNL148C","P53887" => "YNL171C","P34761" => "YNL197C","P40156" => "YNL213C","P53864" => "YNL226W","P53863" => "YNL227C","P53862" => "YNL228W","P23202" => "YNL229C","P13134" => "YNL238W","P33338" => "YNL243W","Q01080" => "YNL248C","P12753" => "YNL250W","P36528" => "YNL252C","P53849" => "YNL255C","P36520" => "YNL284C","P48562" => "YNL298W","P07281" => "YNL302C","P32453" => "YNL315C","P53825" => "YNL324W","P42837" => "YNL325C","P53628" => "YNR023W","P39008" => "YNR052C","P22579" => "YOL004W","Q92328" => "YOL009C","P25038" => "YOL023W","P48525" => "YOL033W","Q01855" => "YOL040C","P19659" => "YOL051W","Q12387" => "YOL076W","P19158" => "YOL081W","P00330" => "YOL086C","P53632" => "YOL115W","P0CX49" => "YOL120C","Q08287" => "YOL144W","P38903" => "YOR014W","P26449" => "YOR026W","P39875" => "YOR033C","P51534" => "YOR035C","P07143" => "YOR065W","Q08490" => "YOR073W","Q08492" => "YOR078W","Q08496" => "YOR080W","Q12416" => "YOR083W","P33297" => "YOR117W","Q12386" => "YOR141C","Q12487" => "YOR150W","P02992" => "YOR187W","P38934" => "YOR198C","Q08620" => "YOR200W","P39744" => "YOR206W","Q08645" => "YOR241W","Q08702" => "YOR258W","P53549" => "YOR259C","Q08745" => "YOR293W","Q08747" => "YOR295W","Q12444" => "YOR309C","Q12499" => "YOR310C","P15801" => "YOR330C","P10964" => "YOR341W","P06776" => "YOR360C","P48589" => "YOR369C","Q12089" => "YPL005W","P32580" => "YPL029W","P17157" => "YPL031C","P48526" => "YPL040C","P39073" => "YPL042C","P39107" => "YPL050C","Q02796" => "YPL055C","P05626" => "YPL078C","Q12672" => "YPL079W","Q02826" => "YPL080C","Q02892" => "YPL093W","P15179" => "YPL104W","P35189" => "YPL129W","P26321" => "YPL131W","Q08916" => "YPL142C","Q12036" => "YPL148C","P39011" => "YPL161C","Q99257" => "YPL169C","P21592" => "YPL172C","Q08921" => "YPL180W","Q08932" => "YPL193W","Q12464" => "YPL235W","Q12060" => "YPL254W","P32383" => "YPL268W","Q12522" => "YPR016C","P0CX25" => "YPR043W","C8ZJ69" => "YPR044C","Q12049" => "YPR045C","P08425" => "YPR047W","Q12425" => "YPR067W","O13584" => "YPR087W","O13548" => "YPR099C","Q06090" => "YPR100W","Q3E7B3" => "YPR108W","P24869" => "YPR119W","Q01454" => "YPR135W","Q06508" => "YPR139C","P17119" => "YPR141C","P32486" => "YPR159W","P34167" => "YPR163C","P23250" => "YIL119C","P32329" => "YLR120C","O13329" => "YDR110W","Q03280" => "YDR457W","Q06211" => "YPR164W","P39683" => "YOR209C","P0CX26" => "YJR094W","P53685" => "YOL068C","P32328" => "YPR111W","P53322" => "YGR260W","P53687" => "YOR025W","P06700" => "YDL042C","P46972" => "YMR035W","P32863" => "YGL163C","P39678" => "YDL056W","P40525" => "YIL052C","P04650" => "YJL189W","P0CX86" => "YDL184C","Q02753" => "YBR191W","P49167" => "YLR325C","P0CX24" => "YOR312C","P24000" => "YGR148C","P0CH09" => "YKR094C","P0CX87" => "YDL133C","P39516" => "YJL191W","P04449" => "YGL031C","P0CX37" => "YPL090C","P56628" => "YFL034C","P51401" => "YNL067W","P0C0W1" => "YJL190C","P14127" => "YDR447C","P48164" => "YNL096C","Q05881" => "YLR287C","P0CX34" => "YOR182C","P33442" => "YLR441C","P05755" => "YBR189W","P26786" => "YOR096W","P02407" => "YML024W","P0CX47" => "YDR025W","P36105" => "YKL006W","P07280" => "YOL121C","Q3E792" => "YGR027C","P40212" => "YMR142C","P0CX32" => "YIL069C");
	$ents_array = array("851223" => "YAL010C","851217" => "YAL016W","851212" => "YAL021C","851196" => "YAL035W","851191" => "YAL040C","851190" => "YAL041W","851250" => "YAL047C","852277" => "YBL006C","852257" => "YBL024W","852241" => "YBL039C","852229" => "YBL051C","852810" => "YGL070C","852222" => "YBL058W","852206" => "YBL072C","856839" => "YBL072C","852191" => "YBL087C","856853" => "YBL087C","852184" => "YBL093C","852177" => "YBL099W","852169" => "YBL105C","852310" => "YBR022W","852325" => "YBR037C","852370" => "YBR078W","852373" => "YBR081C","852254" => "YBR084C","852379" => "YBR084C","852380" => "YBR085W","852388" => "YBR091C","852390" => "YBR093C","852410" => "YBR112C","852419" => "YBR122C","852423" => "YBR126C","852429" => "YBR132C","852451" => "YBR154C","852469" => "YBR171W","852477" => "YBR179C","852479" => "YBR181C","856015" => "YBR181C","1466447" => "YBR196C","1466448" => "YBR196C","852499" => "YBR200W","852501" => "YBR202W","852553" => "YBR251W","852571" => "YBR268W","852580" => "YBR278W","852582" => "YBR279W","852592" => "YBR289W","850351" => "YCL005W","850344" => "YCL016C","850299" => "YCL058C","850297" => "YCL061C","850358" => "YCR002C","850360" => "YCR004C","850367" => "YCR009C","850384" => "YCR020W","850388" => "YCR024C","850391" => "YCR026C","850392" => "YCR027C","850394" => "YCR028C","850401" => "YCR035C","850412" => "YCR045C","850417" => "YCR050C","850419" => "YCR052W","850425" => "YCR061W","850427" => "YCR063W","850429" => "YCR065W","850449" => "YCR087C","850456" => "YCR094W","851557" => "YDL007W","851548" => "YDL014W","851541" => "YDL021W","851511" => "YDL049C","851502" => "YDL057W","851498" => "YDL061C","851497" => "YDL063C","851485" => "YDL074C","851484" => "YDL075W","851477" => "YDL082W","851476" => "YDL083C","855174" => "YDL083C","851420" => "YDL135C","851336" => "YDL136W","851419" => "YDL136W","851591" => "YDR027C","851632" => "YDR060W","851636" => "YDR064W","851637" => "YDR065W","851647" => "YDR075W","851654" => "YDR081C","851656" => "YDR083W","851678" => "YDR101C","851692" => "YDR115W","851716" => "YDR138W","851718" => "YDR140W","851734" => "YDR156W","851737" => "YDR159W","851776" => "YDR195W","851812" => "YDR226W","851832" => "YDR245W","851857" => "YDR264C","851894" => "YDR300C","851937" => "YDR337W","851948" => "YDR347W","851962" => "YDR359C","851968" => "YDR364C","851983" => "YDR377W","851984" => "YDR378C","851990" => "YDR382W","852013" => "YDR404C","852014" => "YDR405W","852061" => "YDR450W","854982" => "YDR450W","852081" => "YDR470C","852111" => "YDR500C","852130" => "YDR518W","852144" => "YDR531W","852145" => "YDR532C","856675" => "YEL036C","856667" => "YEL044W","856660" => "YEL050C","852026" => "YEL054C","856656" => "YEL054C","856648" => "YEL061C","856735" => "YER014C","856741" => "YER020W","856759" => "YER037W","856799" => "YER068W","856801" => "YER070W","856820" => "YER087W","856840" => "YER103W","856847" => "YER111C","856852" => "YER116C","856859" => "YER122C","856862" => "YER125W","856895" => "YER151C","856898" => "YER154W","856899" => "YER155C","856914" => "YER167W","850550" => "YFL001W","850504" => "YFL039C","850551" => "YFR001W","850554" => "YFR004W","850574" => "YFR019W","850597" => "YFR036W","850613" => "YFR052W","852881" => "YGL003C","852868" => "YGL016W","852853" => "YGL030W","852850" => "YGL033W","852835" => "YGL047W","852809" => "YGL071W","852804" => "YGL076C","852802" => "YGL078C","852782" => "YGL097W","852771" => "YGL107C","852748" => "YGL129C","852742" => "YGL135W","855881" => "YGL135W","852734" => "YGL143C","852702" => "YGL173C","852652" => "YGL220W","852646" => "YGL246C","852639" => "YGL253W","852889" => "YGR006W","852924" => "YGR036C","852947" => "YGR056W","852955" => "YGR063C","852969" => "YGR078C","852984" => "YGR092W","852994" => "YGR102C","852996" => "YGR104C","853008" => "YGR111W","853053" => "YGR150C","853075" => "YGR165W","853077" => "YGR167W","853081" => "YGR171C","853091" => "YGR180C","853128" => "YGR214W","853135" => "YGR220C","853178" => "YGR262C","853202" => "YGR285C","856375" => "YHL011C","856389" => "YHR001W","856400" => "YHR009C","856402" => "YHR011W","856415" => "YHR021C","856429" => "YHR034C","856461" => "YHR064C","856463" => "YHR066W","856491" => "YHR091C","856546" => "YHR143W","856552" => "YHR147C","856563" => "YHR158C","856612" => "YHR205W","854813" => "YIL004C","854808" => "YIL009W","854804" => "YIL011W","850590" => "YIL018W","854794" => "YIL018W","854777" => "YIL034C","854771" => "YIL040W","854764" => "YIL047C","854757" => "YIL054W","854696" => "YIL110W","854685" => "YIL121W","854681" => "YIL125W","854673" => "YIL133C","854652" => "YIL154C","854844" => "YIR026C","853450" => "YJL006C","853423" => "YJL029C","853401" => "YJL046W","853382" => "YJL063C","853365" => "YJL080C","853354" => "YJL091C","853315" => "YJL127C","853305" => "YJL136C","853301" => "YJL140W","853259" => "YJL180C","853252" => "YJL187C","853226" => "YJL204C","853221" => "YJL209W","853514" => "YJR054W","853516" => "YJR055W","853522" => "YJR059W","853537" => "YJR074W","853538" => "YJR075W","853578" => "YJR113C","853609" => "YJR144W","853610" => "YJR145C","856610" => "YJR145C","853860" => "YKL009W","853845" => "YKL023W","853811" => "YKL054C","853760" => "YKL101W","853751" => "YKL109W","853720" => "YKL138C","853714" => "YKL143W","853690" => "YKL165C","853684" => "YKL170W","853674" => "YKL180W","853631" => "YKL204W","853875" => "YKR006C","853890" => "YKR020W","853894" => "YKR024C","853929" => "YKR055W","853931" => "YKR057W","850658" => "YLL002W","850654" => "YLL006W","850682" => "YLL045C","850695" => "YLR009W","850716" => "YLR029C","850719" => "YLR032W","850737" => "YLR048W","850757" => "YLR068W","850758" => "YLR069C","850763" => "YLR074C","850805" => "YLR114C","850822" => "YLR131C","850840" => "YLR148W","850878" => "YLR181C","850879" => "YLR182W","850882" => "YLR185W","850897" => "YLR200W","850901" => "YLR204W","850909" => "YLR212C","850923" => "YLR226W","850934" => "YLR233C","850941" => "YLR240W","850945" => "YLR244C","850964" => "YLR260W","850969" => "YLR264W","850973" => "YLR268W","850995" => "YLR288C","851000" => "YLR293C","851002" => "YLR295C","851022" => "YLR312W","851028" => "YLR318W","851030" => "YLR320W","851051" => "YLR337C","851071" => "YLR357W","851072" => "YLR358C","851098" => "YLR382C","851102" => "YLR386W","851115" => "YLR399C","851119" => "YLR403W","851136" => "YLR418C","851141" => "YLR422W","851142" => "YLR423C","851173" => "YLR452C","854994" => "YML014W","854941" => "YML061C","854939" => "YML063W","854886" => "YML088W","854879" => "YML094W","854928" => "YML112W","855028" => "YMR014W","855035" => "YMR021C","855039" => "YMR024W","855048" => "YMR032W","855082" => "YMR060C","855116" => "YMR091C","855122" => "YMR097C","855143" => "YMR116C","855150" => "YMR121C","855190" => "YMR158W","855238" => "YMR198W","855256" => "YMR216C","854489" => "YMR242C","855283" => "YMR242C","855298" => "YMR256C","855299" => "YMR257C","855311" => "YMR269W","855318" => "YMR275C","855325" => "YMR282C","855328" => "YMR284W","855727" => "YNL005C","855669" => "YNL055C","855665" => "YNL059C","855664" => "YNL061W","855661" => "YNL064C","855651" => "YNL073W","855597" => "YNL126W","855584" => "YNL138W","855583" => "YNL139C","855574" => "YNL148C","855524" => "YNL197C","855508" => "YNL213C","855495" => "YNL227C","855492" => "YNL229C","855483" => "YNL238W","855478" => "YNL243W","855473" => "YNL248C","855471" => "YNL250W","855469" => "YNL252C","855466" => "YNL255C","855436" => "YNL284C","855418" => "YNL298W","855414" => "YNL302C","855401" => "YNL315C","855392" => "YNL325C","855757" => "YNR023W","855788" => "YNR052C","854158" => "YOL004W","854153" => "YOL009C","854135" => "YOL023W","854124" => "YOL033W","854117" => "YOL040C","854106" => "YOL051W","854079" => "YOL076W","854073" => "YOL081W","854068" => "YOL086C","854034" => "YOL115W","854029" => "YOL120C","855415" => "YOL120C","854021" => "YOL144W","854179" => "YOR014W","854191" => "YOR026W","854198" => "YOR033C","854200" => "YOR035C","854231" => "YOR065W","854240" => "YOR073W","854245" => "YOR078W","854247" => "YOR080W","854249" => "YOR083W","854284" => "YOR117W","854309" => "YOR141C","854321" => "YOR150W","854359" => "YOR187W","854373" => "YOR198C","854381" => "YOR206W","854415" => "YOR241W","854432" => "YOR258W","854433" => "YOR259C","854468" => "YOR293W","854470" => "YOR295W","854487" => "YOR310C","854508" => "YOR330C","854519" => "YOR341W","854542" => "YOR360C","854551" => "YOR369C","856102" => "YPL005W","856078" => "YPL029W","856076" => "YPL031C","856067" => "YPL040C","856065" => "YPL042C","856057" => "YPL050C","856052" => "YPL055C","856027" => "YPL078C","856026" => "YPL079W","856012" => "YPL093W","856000" => "YPL104W","855974" => "YPL129W","855972" => "YPL131W","855955" => "YPL148C","855942" => "YPL161C","855934" => "YPL169C","855931" => "YPL172C","855922" => "YPL180W","855908" => "YPL193W","855841" => "YPL235W","855821" => "YPL254W","855860" => "YPL268W","856126" => "YPR016C","853557" => "YPR043W","856156" => "YPR043W","856158" => "YPR045C","856160" => "YPR047W","856180" => "YPR067W","856214" => "YPR100W","1466522" => "YPR108W","856236" => "YPR119W","856254" => "YPR135W","856261" => "YPR139C","856263" => "YPR141C","856287" => "YPR159W","856292" => "YPR163C","854687" => "YIL119C","850811" => "YLR120C","851688" => "YDR110W","852068" => "YDR457W","856293" => "YPR164W","854384" => "YOR209C","854086" => "YOL068C","856227" => "YPR111W","853175" => "YGR260W","854190" => "YOR025W","851520" => "YDL042C","855051" => "YMR035W","852713" => "YGL163C","851503" => "YDL056W","854759" => "YIL052C","853250" => "YJL189W","851344" => "YDL184C","851422" => "YDL184C","852489" => "YBR191W","851035" => "YLR325C","853051" => "YGR148C","853969" => "YKR094C","854658" => "YKR094C","853248" => "YJL191W","852852" => "YGL031C","850509" => "YFL034C","855658" => "YNL067W","853249" => "YJL190C","852058" => "YDR447C","855628" => "YNL096C","850993" => "YLR287C","850994" => "YOR182C","854354" => "YOR182C","851162" => "YLR441C","852487" => "YBR189W","854263" => "YOR096W","854984" => "YML024W","851589" => "YDR025W","852337" => "YDR025W","853864" => "YKL006W","854028" => "YOL121C","852911" => "YGR027C","855173" => "YMR142C","854741" => "YIL069C","856805" => "YIL069C");

class FajlBeolvas {

	public $szetszed1 = "\n";
	public $szetszed2 = "\r";
	public $fajl_teljes;
	public $fajl_tomb;

	public function FajlBeolvas($fajl, $t) {

		$hiba = "";
		
		$fajl_beolvas = fopen($fajl,"r");
		if(!$fajl_beolvas) $hiba .= "Nem tudtam beolvasni a <b>". $fajl ."</b> fájlt (lekérő) hozzáadásra!";

		if($hiba != "") die($hiba);

		$fajl_tartalom = fread($fajl_beolvas, filesize($fajl));
		$ujsor = explode($this->szetszed1,$fajl_tartalom);
		if(count($ujsor) < 3 ) $ujsor = explode($this->szetszed2,$fajl_tartalom);
		
		$sor = 0;
		$lekeres_lista = array();
		
		foreach ($ujsor as $sor_id => $sor_tartalom) {
		
			$sor++;				
			if ( empty($sor_tartalom) ) continue;
			else {			
				$mezo = explode(";",$sor_tartalom);
				if($t) {
					if(!array_key_exists(trim($mezo[0]), $lekeres_lista)) $lekeres_lista[trim($mezo[0])] = array(trim($mezo[1]));
					else $lekeres_lista[trim($mezo[0])][] = trim($mezo[1]);
				}
				else {
					$lekeres_lista[trim($mezo[0])] = array();
					foreach ($mezo as $key => $value) {
						if(! array_key_exists(trim($mezo[0]), $lekeres_lista)) $lekeres_lista[trim($mezo[0])] = array(trim($value));
						else $lekeres_lista[trim($mezo[0])][] = trim($value);
					}
				}
			}	
		}		
		$this->fajl_teljes = $fajl_tartalom;
		$this->fajl_tomb = $lekeres_lista;
	}

}	

$jorgensen = new FajlBeolvas($fajl1a, false);
$moretto = new FajlBeolvas($fajl1b, false);
$merged = new FajlBeolvas($fajl1c, false);
$jorg2unip = new FajlBeolvas($fajl2, true);
$unip2entrez = new FajlBeolvas($fajl3, true);

$jorg = $jorgensen->fajl_tomb;
$mor = $moretto->fajl_tomb;
$merge = $merged->fajl_tomb;
$u2j = $jorg2unip->fajl_tomb;
$e2u = $unip2entrez->fajl_tomb;

$sorjj = 0;
$list = array();

foreach ($merge as $ent => $tartalom_array) {

	$this_jorg_ids = array();

// első az ENTREZ iD

	$jorgmorg = false;
	$return = $ent . ";";

	if(array_key_exists($ent, $ents_array)) {
		
		$jorgmorg = true;
		$this_jorg_ids[] = $ents_array[$ent];

	}

// második uniport id vagy NONE

	if(array_key_exists($ent, $e2u)) {

		$h = ""; // uniprot id
		$k = ""; // nev SGD

		foreach ($e2u[$ent] as $key => $unip) {

			$h .= $unip . ",";
			if(array_key_exists($unip, $unips_array)) $jorgmorg = $unips_array[$unip];

// harmadik S. cerevisiae ORF vagy NONE

			if(array_key_exists($unip, $u2j)) {

				foreach ($u2j[$unip] as $key2 => $v) {
					$v = strtoupper($v);
					if(strpos($k, $v) === false) $k .= $v.",";
					if(array_key_exists($v, $mor) && !in_array($v, $this_jorg_ids)) {
						$jorgmorg = true;
						$this_jorg_ids[] = $v;
					}
				}

			}
			else $k .= "NONE,";

		}

		$h = substr($h, 0, -1);
		$k = substr($k, 0, -1);

	}
	else $h = "NONE ";

	$return .= $h . ";";

	if($jorgmorg && ($k == "NONE" OR $k == "NONE,NONE")) $k = $this_jorg_ids[0];
	if($k == "") $return .= "NONE;";
	else $return .= $k . ";";

// [4] a normal nev, [5]/[6] BC, [7]/[8] CC, [9] ints 

	$return .= strtoupper($tartalom_array[1]) . ";";
	$return .= str_pad( $tartalom_array[2], 10, "0") . ";";
	$return .= str_pad( $tartalom_array[3], 4, "0", STR_PAD_LEFT) . ";";
	$return .= str_pad( $tartalom_array[4], 10, "0") . ";";
	$return .= str_pad( $tartalom_array[5], 4, "0", STR_PAD_LEFT) . ";";
	$return .= str_pad( $tartalom_array[6], 3, "0", STR_PAD_LEFT) . ";";

// [10]/[11]/[12]/[13] JORGMORG

	if( $jorgmorg )	{

		$z1 = "";
		$z2 = "";
		$z3 = "";
		$z4 = "";

		foreach ($this_jorg_ids as $k => $jorgmorg) {

			$z1 .= $mor[$jorgmorg][2] . ",";

			if($mor[$jorgmorg][3] == "JORGENSEN") $z2 .= $jorg[$jorgmorg][2] . "-" . $jorg[$jorgmorg][3] . ",";
			else $z2 .= "n/a,";
			if($mor[$jorgmorg][3] == "JORGENSEN") $z3 .= $jorg[$jorgmorg][4] . ",";
			else $z3 .= "n/a,";		
			
			$z4 .= $mor[$jorgmorg][3].",";
		}

		$return .= substr($z1, 0, -1) . ";" . substr($z2, 0, -1) . ";" . substr($z3, 0, -1) . ";" . substr($z4, 0, -1) . ";";

	}
	else $return .= "n/a;n/a;n/a;FIRST";

	if( $jorgmorg ) $sorjj++;

// OVER

	$return .= "\n";
	$list[] = $return;
}

print "<textarea>\n";
foreach ($list as $key => $value) print $value;
print "</textarea>\n";

print "<textarea>\n";
foreach ($ents_array as $key => $value) print $key."\n";
print "</textarea>\n";
print $sorjj;

?>