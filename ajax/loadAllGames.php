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
	
	$pageLimit = 100*($pageid-1);
	
	$sortOrder = $_POST['sortOrder'];
	$sort = $_POST['sort'];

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
	$where = "";
	if($min_date != $_POST["minDate"] || $max_date != $_POST["maxDate"]){
		$where = $where." Where date between '$min_date-01-01' and '$max_date-12-31'";
		$bTest = true;
	}
	if($min_noteP > 0 || $max_noteP < 20){
		if($bTest)
			$where = $where." AND noteP ";
		else
			$where = $where." Where noteP ";
		$where = $where."BETWEEN " .$min_noteP. " AND ". $max_noteP;
		$bTest = true;
	}
	if($min_noteL > 0.0 || $max_noteL < 20){
		if($bTest)
			$where = $where." AND noteL ";
		else
			$where = $where." Where noteL ";
		$where = $where."BETWEEN " .$min_noteL. " AND ". $max_noteL;
		$bTest = true;
	}
	if($min_nbrNotes > 0 || $max_nbrNotes < 5000){
		if($bTest)
			$where = $where." AND nbrnotes ";
		else
			$where = $where." Where nbrnotes ";
		$where = $where."BETWEEN " .$min_nbrNotes. " AND ". $max_nbrNotes;
		$bTest = true;
	}
	if($genre != $sNull){
		if($bTest)
			$where = $where." AND ";
		else
			$where = $where." Where ";

		$result = "";
		foreach($genre as $g){
			$g = getFormatedString($g);
			if($radioGenre == "or")
				$where = $where." genres Like '%$g%' OR";
			else{
				if(count($genre) == 1)
					$where = $where." genres Like '$g' AND";
				else{
					pc_permute($genre, $result);
					$result = substr($result,0,-1);
					$result = preg_replace('/(?<=[^\(,])\'(?=[^\),])/',"\\'",$result);
					$where = $where." genres in ($result) OR";
					break;
				}
			}
		}
		$where = substr($where,0,-3);
	}
	
	$from = "(
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PC' as support from gamespc $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Switch' as support from gamesnswitch $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PS4' as support from gamesps4 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'ONE' as support from gamesxboxone $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Wii U' as support from gameswiiu $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, '3DS' as support from games3ds $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Vita' as support from gamespsvita $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, '360' as support from gamesxbox360 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Xbox' as support from gamesxbox $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PS3' as support from gamesps3 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PSP' as support from gamespsp $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PS2' as support from gamesps2 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'PS1' as support from gamesps1 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Wii' as support from gameswii $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'DS' as support from gamesnintendods $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'GC' as support from gamesgamecube $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'GBA' as support from gamesgba $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'N64' as support from gamesnintendo64 $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'GB' as support from gamesgb $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'SNES' as support from gamessnes $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Dreamcast' as support from gamesdreamcast $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'Saturn' as support from gamessaturn $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'MegaCD' as support from gamesmegacd $where
		UNION ALL
		SELECT *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, 'MD' as support from gamesmegadrive $where
)";
	
	$query = "select SQL_CALC_FOUND_ROWS *, max($sort) as maxnote, GROUP_CONCAT(support) as supports, GROUP_CONCAT(id) as ids
	from $from A group by label order by maxnote $sortOrder limit $pageLimit,100";
	
	$res = custom_query($connec, $query);
	$recnbr = mysqli_num_rows($res);
	
	$totalres = custom_query($connec, "SELECT FOUND_ROWS() AS NbRows");
	$row = mysqli_fetch_array($totalres);
	$totalrec = $row["NbRows"];

	if($recnbr > 0){
		$content = $totalrec;
		$content .= "<table id='tbl-games' class='table table-striped table-bordered table-hover'>
					<theader>
						<tr>
							<th class='info' rowspan='2' style='cursor: auto;text-decoration:none'>Jeu</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' style='cursor: auto;text-decoration:none'>Date de sortie</th>
							<th class='info hidden-xs hidden-sm text-center' colspan='3' style='cursor: auto;text-decoration:none'>Notes</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' style='cursor: auto;text-decoration:none'>Nombre de notes lecteurs</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' style='cursor: auto;text-decoration:none'>Genre(s)</th>
							<th class='info hidden-xs hidden-sm' rowspan='2' style='cursor: auto;text-decoration:none'>Support(s)</th>
						</tr>
						<tr>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteG\")'>Globale</th>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteP\")'>Rédaction</th>
							<th class='info hidden-xs hidden-sm' onclick='loadGames(1,\"noteL\")'>Lecteurs</th>
						</tr>
					</theader>";

		while($row = mysqli_fetch_array($res)){
			
			//post treatment
			$arrSupports = explode(",",$row['supports']);
			$arrIds = explode(",",$row['ids']);
			
			if(count($arrSupports) > 1){
				$query = "";
				for($i = 0 ; $i< count($arrIds) ; $i++)
					$query .= " UNION select *, IF(noteL = 0.0,noteP,round(((noteP+noteL)/2.0),1)) as noteG, ".getConsole($arrSupports[$i]). " where id=".$arrIds[$i];
				$query = substr($query,7);
				$query = " select * from ($query) U order by $sort desc";
				$result = custom_query($connec, $query);
				$row = mysqli_fetch_array($result);
				
				$mainSupport = $row['supports'] ;
				sort($arrSupports);
				$supports = "";
				foreach($arrSupports as $supp){
					if($supp == $mainSupport)
						$supports.=", <strong>".$supp."</strong>";
					else
						$supports.=", ".$supp;
				}
				$supports = substr($supports,2);
			}
			else
				$supports = "<strong>".$row['supports']."</strong>";
			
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
								<a href=http://www.jeuxvideo.com".$link." target='_blank' data-toggle='tooltip' title='<img style=\"width:100%\" src=\"".$linkImg."\" />' style='font-weight:bold'>" . $label . "</a><span class='span-date hidden-md hidden-lg'>".$date."</span><br>
								<div class='hidden-md hidden-lg'>
								Notes : <span style='font-weight:bold'>".$noteG."</span><span style='font-style:italic;font-size:0.9em'> basée sur </span><span class='span-noteP'>".$noteP."</span> et <span class='span-noteL'>".$noteL." (".$nbrnotes.")</span><span class='span-genres'>".$genres."</span></div>
							</td>";
			$content .= "<td class='hidden-xs hidden-sm'>".$date."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='font-weight:bold'>".$noteG."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='color:#CC0000'>".$noteP."</td>";
			$content .= "<td class='hidden-xs hidden-sm span-noteL'>".$noteL."</td>";
			$content .= "<td class='hidden-xs hidden-sm'>".$nbrnotes."</td>";
			$content .= "<td class='hidden-xs hidden-sm' style='color:#001056'>".$genres."</td>";
			$content .= "<td class='hidden-xs hidden-sm'>".$supports."</td></tr>";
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

	function getConsole($supp){
		switch ($supp) {
			case "PC":
				return "'PC' as supports from gamespc";
			case "Switch":
				return "'Switch' as supports from gamesnswitch";
			case "PS4":
				return "'PS4' as supports from gamesps4";
			case "ONE":
				return "'ONE' as supports from gamesxboxone";
			case "Vita":
				return "'VITA' as supports from gamespsvita";
			case "3DS":
				return "'3DS' as supports from games3ds";
			case "Wii U":
				return "'Wii U' as supports from gameswiiu";
			case "360":
				return "'360' as supports from gamesxbox360";
			case "Xbox":
				return "'Xbox' as supports from gamesxbox";
			case "PS3":
				return "'PS3' as supports from gamesps3";
			case "PSP":
				return "'PSP' as supports from gamespsp";
			case "PS2":
				return "'PS2' as supports from gamesps2";
			case "PS1":
				return "'PS1' as supports from gamesps1";
			case "Wii":
				return "'Wii' as supports from gameswii";
			case "DS":
				return "'DS' as supports from gamesnintendods";
			case "N64":
				return "'N64' as supports from gamesnintendo64";
			case "GC":
				return "'GC' as supports from gamesgamecube";
			case "GBA":
				return "'GBA' as supports from gamesgba";
			case "GB":
				return "'GB' as supports from gamesgb";
			case "SNES":
				return "'SNES' as supports from gamessnes";
			case "Dreamcast":
				return "'Dreamcast' as supports from gamesdreamcast";
			case "Saturn":
				return "'Saturn' as supports from gamessaturn";
			case "MegaCD":
				return "'MegaCD' as supports from gamesmegacd";
			case "MD":
				return "'MD' as supports from gamesmegadrive";
		}
	}
?>
