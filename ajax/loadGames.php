<?php

	include_once("../config.php");
	
	$content = "";
	$sNull = "null";
	
	Db_connect($connec);

	// if changed page
	if(isset($_POST['page']) && !empty($_POST['page']))
		$pageid = intval($_POST['page']);
	else
		$pageid = 1;

	$query = "select *, round(((IF(noteP='0',-20,noteP)+IF(noteL='0.0',noteP,noteL))/2.0),1) as noteG from ".$_POST["idConsole"];
	
	$pageLimit = 100*($pageid-1);
	
	$sortOrder = $_POST['sortOrder'];
	$sort = $_POST['sort'];
	$search = $_POST['search'];

	$min_date = intval($_POST['date'][0]);
	$max_date = intval($_POST['date'][1]);
	
	$min_noteP = intval($_POST['noteP'][0]);
	$max_noteP = intval($_POST['noteP'][1]);
	
	$min_noteL = floatval($_POST['noteL'][0]);
	$max_noteL = floatval($_POST['noteL'][1]);
	
	$min_nbrNotes = intval($_POST['nbrNotes'][0]);
	$max_nbrNotes = intval($_POST['nbrNotes'][1]);

	$genre = $_POST['genre'];
	$radioGenre = $_POST['radioGenre'];
	
	$bTest = false;
	
	if($min_date != $_POST["minDate"] || $max_date != $_POST["maxDate"]){
		$query = $query." Where date between '$min_date-01-01' and '$max_date-12-31'";
		$bTest = true;
	}
	if($min_noteP > 0 || $max_noteP < $_POST["maxNoteP"]){
		if($bTest)
			$query = $query." AND noteP ";
		else
			$query = $query." Where noteP ";
		$query = $query."BETWEEN " .$min_noteP. " AND ". $max_noteP;
		$bTest = true;
	}
	if($min_noteL > 0.0 || $max_noteL < $_POST["maxNoteL"]){
		if($bTest)
			$query = $query." AND noteL ";
		else
			$query = $query." Where noteL ";
		$query = $query."BETWEEN " .$min_noteL. " AND ". $max_noteL;
		$bTest = true;
	}
	if($min_nbrNotes > 0 || $max_nbrNotes < $_POST["maxNbrNotes"]){
		if($bTest)
			$query = $query." AND nbrnotes ";
		else
			$query = $query." Where nbrnotes ";
		$query = $query."BETWEEN " .$min_nbrNotes. " AND ". $max_nbrNotes;
		$bTest = true;
	}
	if($search != $sNull){
		if($bTest)
			$query = $query." AND label ";
		else
			$query = $query." Where label ";
		$search = getFormatedString($search);
		
		$query .= "LIKE '%" .$search. "%'";
		$bTest = true;
	}
	
	//$brands = implode(',',$brands);
	if($genre != $sNull){
		if($bTest)
			$query = $query." AND (";
		else
			$query = $query." Where (";

		$result = "";
		foreach($genre as $g){
			$g = getFormatedString($g);
			if($radioGenre == "or")
				$query = $query." genres Like '%$g%' OR";
			else{
				if(count($genre) == 1)
					$query = $query." genres Like '$g' AND";
				else{
					pc_permute($genre, $result);
					$result = substr($result,0,-1);
					$result = preg_replace('/(?<=[^\(,])\'(?=[^\),])/',"\\'",$result);
					$query = $query." genres in ($result) OR";
					break;
				}
			}
		}
		$query = substr($query,0,-3);
		$query = $query.")";
		$bTest = true;
	}
	
	$totalres = custom_query($connec, $query);

	$query .= " order by ".$sort." $sortOrder limit $pageLimit,100";
	
	$res = custom_query($connec, $query);
	$recnbr = mysqli_num_rows($res);
	$totalrec = mysqli_num_rows($totalres);

	if($recnbr > 0){
		$content = $totalrec;
		$content .= "<table id='tbl-games' class='table table-striped table-bordered table-hover'>
					<theader>
						<tr>
							<th class='info' rowspan='2' onclick='loadGames(1,\"label\")'>Jeu</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' onclick='loadGames(1,\"date\")'>Date de sortie</th>
							<th class='info hidden-xs hidden-sm text-center' colspan='3' style='cursor: auto;text-decoration:none'>Notes</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' onclick='loadGames(1,\"nbrnotes\")'>Nombre de notes lecteurs</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' onclick='loadGames(1,\"genres\")'>Genre(s)</th>
						</tr>
						<tr>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteG\")'>Globale</th>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteP\")'>Rédaction</th>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteL\")'>Lecteurs</th>
						</tr>
					</theader>";

		while($row = mysqli_fetch_array($res)){
			
			$label = $row['label'];
			$link = $row['lien'];
			$linkImg = $row['lienImg'];
			$date = $row['date'];
			$noteP = $row['noteP'];
			if($noteP == 0)
				$noteP = "-";
			
			$noteL = $row['noteL'];
			if($noteL == 0)
				$noteL = "-";
			
			$noteG = "-";
			if($noteP > 0 && $noteL > 0)
				$noteG = str_replace(".0","",$row['noteG']);
			else if($noteP > 0)
				$noteG = $noteP;
			
			$nbrnotes = $row['nbrnotes'];
			$genres = $row['genres'];
			
			$date = date("d-m-Y",strtotime($date));
			if(strpos($date,"1950") !== false)
				$date = "Inconnue";
			else if(strpos($date,"01-01") !== false)
				$date = substr($date,-4);
			
			$content .= "<tr><td>
								<a href=http://www.jeuxvideo.com".$link." target='_blank' style='font-weight:bold' data-toggle='tooltip' title='<img style=\"width:100%\" src=\"".$linkImg."\" />'>" . $label . "</a><span class='span-date hidden-md hidden-lg'>".$date."</span><br>
								<div class='hidden-md hidden-lg'>
								Notes : <span style='font-weight:bold'>".$noteG."</span><span style='font-style:italic;font-size:0.9em'> basée sur </span><span class='span-noteP'>".$noteP."</span> et <span class='span-noteL'>".$noteL." (".$nbrnotes.")</span><span class='span-genres'>".$genres."</span></div>
							</td>";
			$content .= "<td class='hidden-xs hidden-sm'>".$date."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='font-weight:bold'>".$noteG."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='color:#CC0000'>".$noteP."</td>";
			$content .= "<td class='hidden-xs hidden-sm span-noteL'>".$noteL."</td>";
			$content .= "<td class='hidden-xs hidden-sm'>".$nbrnotes."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='color:#001056'>".$genres."</td></tr>";
		}

		$content .= "</table>";

		// pagination
		$pagesnbr = ceil($totalrec / 100);
		
		include_once("../paginate.php");
		if(isset($_POST['page']))
			$content .= paginate($pagesnbr,$_POST['page']);
		else
			$content .= paginate($pagesnbr,1);

	}
	
	if(isset($connec)) mysqli_close($connec);

	echo $content;

?>
