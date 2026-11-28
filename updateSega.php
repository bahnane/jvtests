<?php

	ini_set("max_execution_time",40000);
	
	/*$console = "gamesdreamcast";
	$console = "gamessaturn";
	$console = "gamesmegacd";
	$console = "gamesmegadrive";*/
	
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	
	$console = "gamesdreamcast";
	$query = "select * from ".$console;
	$res = mysqli_query($connec, $query);
	$result = "";
	while($row = mysqli_fetch_array($res)){
		
		$idGame = $row['id'];
		$label = $row['label'];
		$link = $row['lien'];
		$notePP = $row['noteP'];
		$nbrnotess = $row['nbrnotes'];

		// go to game page
		$gamePage = @file_get_contents("http://www.jeuxvideo.com".$link);
		$gamePage = preg_replace('/\s{2,}/',"",$gamePage);
		
		$noteL = '0.0';
		$nbrnotes = '0';
		// noteL
		preg_match('/(?<=hit-note-l" itemprop="ratingValue">).+?(?=<\/div>)/',$gamePage,$arrRegex);
		if(!empty($arrRegex)){
			$noteL = $arrRegex[0];
			preg_match('/(?<="ratingCount">)\d+/',$gamePage,$arrRegex);
			$nbrnotes = $arrRegex[0];
		}
		
		$noteP = $notePP;
		if($notePP == 0){
			preg_match('/hit-note-r.+?<\/div>/',$gamePage,$arrRegex);
			if(!empty($arrRegex)){
				preg_match('/(?<=ratingValue">)\d+/',$arrRegex[0],$arrRegex);
				if(!empty($arrRegex))
					$noteP = $arrRegex[0];
			}
		}
		
		if($nbrnotess != $nbrnotes || $notePP != $noteP)
			$result .= "update ".$console." set noteP=".$noteP.",noteL=".$noteL.",nbrnotes=".$nbrnotes." where id=".$idGame.";";
	}
	
	file_put_contents("updateNotes.txt",$result, FILE_APPEND);
	if(isset($connec)) mysqli_close($connec);
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	$result = "";
	
	$console = "gamessaturn";
	$query = "select * from ".$console;
	$res = mysqli_query($connec, $query);
	while($row = mysqli_fetch_array($res)){
		
		$idGame = $row['id'];
		$label = $row['label'];
		$link = $row['lien'];
		$notePP = $row['noteP'];
		$nbrnotess = $row['nbrnotes'];

		// go to game page
		$gamePage = @file_get_contents("http://www.jeuxvideo.com".$link);
		$gamePage = preg_replace('/\s{2,}/',"",$gamePage);
		
		$noteL = '0.0';
		$nbrnotes = '0';
		// noteL
		preg_match('/(?<=hit-note-l" itemprop="ratingValue">).+?(?=<\/div>)/',$gamePage,$arrRegex);
		if(!empty($arrRegex)){
			$noteL = $arrRegex[0];
			preg_match('/(?<="ratingCount">)\d+/',$gamePage,$arrRegex);
			$nbrnotes = $arrRegex[0];
		}
		
		$noteP = $notePP;
		if($notePP == 0){
			preg_match('/hit-note-r.+?<\/div>/',$gamePage,$arrRegex);
			if(!empty($arrRegex)){
				preg_match('/(?<=ratingValue">)\d+/',$arrRegex[0],$arrRegex);
				if(!empty($arrRegex))
					$noteP = $arrRegex[0];
			}
		}
		
		if($nbrnotess != $nbrnotes || $notePP != $noteP)
			$result .= "update ".$console." set noteP=".$noteP.",noteL=".$noteL.",nbrnotes=".$nbrnotes." where id=".$idGame.";";
	}
	
	file_put_contents("updateNotes.txt",$result, FILE_APPEND);
	if(isset($connec)) mysqli_close($connec);
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	$result = "";
	
	$console = "gamesmegacd";
	$query = "select * from ".$console;
	$res = mysqli_query($connec, $query);
	while($row = mysqli_fetch_array($res)){
		
		$idGame = $row['id'];
		$label = $row['label'];
		$link = $row['lien'];
		$notePP = $row['noteP'];
		$nbrnotess = $row['nbrnotes'];

		// go to game page
		$gamePage = @file_get_contents("http://www.jeuxvideo.com".$link);
		$gamePage = preg_replace('/\s{2,}/',"",$gamePage);
		
		$noteL = '0.0';
		$nbrnotes = '0';
		// noteL
		preg_match('/(?<=hit-note-l" itemprop="ratingValue">).+?(?=<\/div>)/',$gamePage,$arrRegex);
		if(!empty($arrRegex)){
			$noteL = $arrRegex[0];
			preg_match('/(?<="ratingCount">)\d+/',$gamePage,$arrRegex);
			$nbrnotes = $arrRegex[0];
		}
		
		$noteP = $notePP;
		if($notePP == 0){
			preg_match('/hit-note-r.+?<\/div>/',$gamePage,$arrRegex);
			if(!empty($arrRegex)){
				preg_match('/(?<=ratingValue">)\d+/',$arrRegex[0],$arrRegex);
				if(!empty($arrRegex))
					$noteP = $arrRegex[0];
			}
		}
		
		if($nbrnotess != $nbrnotes || $notePP != $noteP)
			$result .= "update ".$console." set noteP=".$noteP.",noteL=".$noteL.",nbrnotes=".$nbrnotes." where id=".$idGame.";";
	}

	file_put_contents("updateNotes.txt",$result, FILE_APPEND);
	if(isset($connec)) mysqli_close($connec);
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	$result = "";	
	
	$console = "gamesmegadrive";
	$query = "select * from ".$console;
	$res = mysqli_query($connec, $query);
	while($row = mysqli_fetch_array($res)){
		
		$idGame = $row['id'];
		$label = $row['label'];
		$link = $row['lien'];
		$notePP = $row['noteP'];
		$nbrnotess = $row['nbrnotes'];

		// go to game page
		$gamePage = @file_get_contents("http://www.jeuxvideo.com".$link);
		$gamePage = preg_replace('/\s{2,}/',"",$gamePage);
		
		$noteL = '0.0';
		$nbrnotes = '0';
		// noteL
		preg_match('/(?<=hit-note-l" itemprop="ratingValue">).+?(?=<\/div>)/',$gamePage,$arrRegex);
		if(!empty($arrRegex)){
			$noteL = $arrRegex[0];
			preg_match('/(?<="ratingCount">)\d+/',$gamePage,$arrRegex);
			$nbrnotes = $arrRegex[0];
		}
		
		$noteP = $notePP;
		if($notePP == 0){
			preg_match('/hit-note-r.+?<\/div>/',$gamePage,$arrRegex);
			if(!empty($arrRegex)){
				preg_match('/(?<=ratingValue">)\d+/',$arrRegex[0],$arrRegex);
				if(!empty($arrRegex))
					$noteP = $arrRegex[0];
			}
		}
		
		if($nbrnotess != $nbrnotes || $notePP != $noteP)
			$result .= "update ".$console." set noteP=".$noteP.",noteL=".$noteL.",nbrnotes=".$nbrnotes." where id=".$idGame.";";
	}

	file_put_contents("updateNotes.txt",$result, FILE_APPEND);
	if(isset($connec)) mysqli_close($connec);

?>
