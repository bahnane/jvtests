<?php

	ini_set("max_execution_time",40000);
	
	/*$console = "gamesgamecube";
	$console = "gamessnes";
	$console = "gameswii";
	$console = "gamesnintendo64";*/
	
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	
	$console = "gamesgamecube";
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
	$console = "gamessnes";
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
	
	$console = "gameswii";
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
	
	$console = "gamesnintendo64";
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
	$console = "gameswiiu";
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
	$console = "gamesnswitch";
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
