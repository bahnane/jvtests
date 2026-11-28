<?php

	include_once("../config.php");
	
	$content = "";
	$IdCol = $_POST['IdCol'];
	$sortOrder = ($_POST['sortOrder'] == "desc") ? SORT_DESC : SORT_ASC; 
	
	Db_connect($con);
	
	$arrConsoles = array("gamespc","gamesxbox","gamesxboxone","gamesxbox360","gamesnswitch","gamesnintendo64","gamesnintendods","gamesgamecube","gamesgb","gamesgba","gameswii","gameswiiu","gamessnes","games3ds","gamessaturn","gamesdreamcast","gamesmegacd","gamesmegadrive","gamesps1","gamesps2","gamesps3","gamesps4","gamespsp","gamespsvita");
	
	$consoles = [];
	foreach($arrConsoles as $console){
		// nbr jeux sortis
		$query = "select count(label) as nbr from $console";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$nbrGames = $row["nbr"];
		// nbr jeux notés
		$query = "select count(label) as nbr from $console where noteL > 0.0 OR noteP > 0";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$nbrNotedGames = $row["nbr"];
		// moyenne noteP
		$query = "select SUM(noteP)/COUNT(label) as nbr from $console where noteP > 0";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$notePAvg = $row["nbr"];
		// moyenne noteL
		$query = "select SUM(noteL)/COUNT(label) as nbr from $console where noteL > 0.0";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$noteLAvg = $row["nbr"];
		// nbr avis lecteurs
		$query = "select SUM(nbrnotes) as nbr from $console where nbrnotes > 0";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$nbrNoteL = $row["nbr"];
		// moyenne noteG
		$noteGAvg = (floatval($noteLAvg) + floatval($notePAvg))/2;
		// magic number
		$query = "select COUNT(label) as nbr from $console where noteP > 14 or (noteL > 14.9 and nbrnotes > 10)";
		$res = custom_query($con, $query);
		$row = mysqli_fetch_array($res);
		$magic = $row["nbr"];

		$consoles[] = ['rank' => "0",'console' => $console, 'avgnoteg' => $noteGAvg, 'avgnotep' => $notePAvg, 'avgnotel' => $noteLAvg, 'nbrnotesl' => $nbrNoteL, 'nbrnotedgames' => $nbrNotedGames, 'nbrgames' => $nbrGames, 'metascore' => $magic];
	}

	array_sort_by_column($consoles, 'metascore' , SORT_DESC);
	
	$i = 1;
	foreach($consoles as &$value)
		$value["rank"] = "".$i++;
		
	array_sort_by_column($consoles, $IdCol, $sortOrder);
	
	/*
	<th class='info hidden-xs hidden-sm' onclick='sortCol(\"rank\")'>Classement</th>
	<th class='info hidden-xs hidden-sm' onclick='sortCol(\"metascore\")' data-toggle='tooltip' title='Nombre des jeux ayant :<br>- une note de rédaction supérieure à 14<br>- une moyenne de notes lecteurs supérieure à 14.9'>Metascore <span class='glyphicon glyphicon-info-sign' aria-hidden='true'></span></th>
	*/
	$content .="<table id='tbl-games' class='table table-bordered'>
					<th class='info hidden-xs hidden-sm' style='cursor: auto;text-decoration:none'>Console</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"avgnoteg\")'>Moyenne note globale</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"avgnotep\")'>Moyenne note rédaction</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"avgnotel\")'>Moyenne note lecteurs</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"nbrgames\")'>Nombre de jeux total</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"nbrnotedgames\")'>Nombre de jeux notés</th>
					<th class='info hidden-xs hidden-sm' onclick='sortCol(\"nbrnotesl\")'>Nombre d'avis lecteurs total</th>";
							
	foreach($consoles as $c){
		/*
		<td class='hidden-xs hidden-sm' style='font-weight:bold;font-size:2.4em;color:red'>".$c["rank"]."</td>
		<span style='font-weight:bold;font-size:1.5em;color:red'>".$c["rank"].". </span>
		<li>Metascore : <span style='font-weight:bold;color:#002f46;font-size:1.2em'>".$c["metascore"]."</span></li>
		*/
		$content .= "<tr>
		<td class='hidden-md hidden-lg' style='text-align:left'>
			<a href='".$c["console"].".php'><img src='img/".$c["console"].".jpg' style='max-width:100px'/></a>
			<ul style='padding-left:20px'>
				<li>Moyenne note globale : <span style='font-weight:bold'>".round($c["avgnoteg"],2)."</span></li>
				<li>Moyenne note rédaction : <span style='color:#CC0000'>".round($c["avgnotep"],2)."</span></li>
				<li>Moyenne note lecteurs : <span style='color:#777'>".round($c["avgnotel"],2)."</span></li>
				<li>Nombre de jeux total : <span style='color:#4da0cd'>".$c["nbrgames"]."</span></li>
				<li>Nombre de jeux notés : <span style='color:#4da0cd'>".$c["nbrnotedgames"]."</span></li>
				<li>Nombre d'avis lecteurs total : <span style='color:#777'>".$c["nbrnotesl"]."</span></li>
			<ul>
		</td>";
		$content .= "<td class='hidden-xs hidden-sm'><a href='".$c["console"].".php' target='_blank'><img src='img/".$c["console"].".jpg' style='max-width:200px;max-height:100px;'/></a></td>";
		//$content .= "<td class='hidden-xs hidden-sm' style='font-weight:bold;color:#002f46;font-size:1.5em'>".$c["metascore"]."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='font-weight:bold;font-size:1.3em'>".round($c["avgnoteg"],2)."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='color:#CC0000;font-size:1.3em'>".round($c["avgnotep"],2)."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='color:#777;font-size:1.3em'>".round($c["avgnotel"],2)."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='color:#4da0cd;font-size:1.3em'>".$c["nbrgames"]."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='color:#4da0cd;font-size:1.3em'>".$c["nbrnotedgames"]."</td>";
		$content .= "<td class='hidden-xs hidden-sm' style='color:#777;font-size:1.3em'>".$c["nbrnotesl"]."</td></tr>";
	}
	
	$content .= "</table>";
	
	if(isset($connec)) mysqli_close($con);

	echo $content;
	
	function array_sort_by_column(&$arr, $col, $dir = SORT_ASC) {
		$sort_col = array();
		foreach ($arr as $key=> $row) {
			$sort_col[$key] = $row[$col];
		}
		array_multisort($sort_col, $dir, $arr);
	}

?>
