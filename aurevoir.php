<?php

if (session_status() == PHP_SESSION_NONE) {
	session_start();
}

if(!function_exists("Db_connect")){
	function Db_connect(&$connection){
		$connection = mysqli_connect("localhost","root","", "jvc_test_page");
		mysqli_set_charset($connection,"utf8");
		if (mysqli_connect_errno())
			echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}
}

if(!function_exists("custom_query")){
	function custom_query($c, $query){
		if($res = mysqli_query($c, $query))
			return $res;
		else{
			echo "Query Error : ".mysqli_error($c);
			return false;
		}
	}
}

if(!function_exists("protect_str")){
	function protect_str($str, $c){
		$str = stripslashes($str);
		$str = mysqli_real_escape_string($c, $str);
		return $str;
	}
}
if(!function_exists("getFormatedString")){
	function getFormatedString($str){
		$str = str_replace('"',"%",$str);
		$str = str_replace("'","%",$str);
		$str = str_replace('\\',"%",$str);
		$str = preg_replace('/\%+/',"%",$str);
		return $str;
	}
}

if(!function_exists("pc_permute")){
	function pc_permute($items, &$result, $perms = array( )) {
		if (empty($items)) { 
			$result .= "'". join(' | ', $perms) . "',";
		}  else {
			for ($i = count($items) - 1; $i >= 0; --$i) {
				 $newitems = $items;
				 $newperms = $perms;
				 list($foo) = array_splice($newitems, $i, 1);
				 array_unshift($newperms, $foo);
				 pc_permute($newitems, $result, $newperms);
			 }
		}
	}
}

if(!function_exists("getMetaDesc")){
	function getMetaDesc(){
		echo "<meta name='description' content=\"Retrouver l'ancienne page de tests de jeuxvideo.com : PC, PS4, Xbox One, Nintendo Switch, Wii U, PS Vita, 3DS\">";
	}
}

if(!function_exists("getIncludes")){
	function getIncludes(){
		echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
		<script src="js/bootstrap.min.js" type="text/javascript"></script>
		<script src="js/bootstrap-slider.min.js" type="text/javascript"></script>
		<script src="js/script.js" type="text/javascript"></script>
		<script src="js/bootstrap-multiselect.js" type="text/javascript"></script>
		<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="css/bootstrap.min.css" media="all" type="text/css">
		<link rel="stylesheet" href="css/bootstrap-slider.min.css" media="all" type="text/css" />
		<link rel="stylesheet" href="css/style.css" media="all" type="text/css" />
		<link rel="stylesheet" href="css/bootstrap-multiselect.css" media="all" type="text/css" />
		<div class="modal fade" id="modal-sharelink" tabindex="-1" role="dialog">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-body">
				<p id="p-linktoshare" style="word-wrap:break-word"></p>
			  </div>
			  <div class="modal-footer">
				<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Fermer</button>
			  </div>
			</div>
		  </div>
		</div>';
	}
}

if(!function_exists("getHiddenDiv")){
	function getHiddenDiv($console){
		Db_connect($con);
		$res = custom_query($con, "select (select MIN(date) from $console where date > '1950-01-01') as minDate, MAX(date) as maxDate, MIN(NULLIF(noteL, 0)) as minNoteL, MAX(noteL) as maxNoteL, MIN(NULLIF(noteP, 0)) as minNoteP, MAX(noteP) as maxNoteP, MIN(nbrnotes) as minNbrNotes, MAX(nbrnotes) as maxNbrNotes from ".$console);
		$d = mysqli_fetch_assoc($res);
		$str ='<div style="display:none">
			<span id="idConsole">'.$console.'</span>
			<span id="minDate">'.substr($d['minDate'],0,4).'</span>
			<span id="maxDate">'.substr($d['maxDate'],0,4).'</span>
			<span id="maxNoteP">'.$d['maxNoteP'].'</span>
			<span id="maxNoteL">'.$d['maxNoteL'].'</span>
			<span id="maxNbrNotes">'.$d['maxNbrNotes'].'</span>
			<span id="currentCol">noteG</span>
			<span id="nextSort">asc</span>
			<span id="isSearch">0</span>
		</div>';
		if(isset($con)) mysqli_close($con);
		
		echo $str;
	}
}

if(!function_exists("getNavbar")){
	function getNavbar($oldies, $order){
		$str = '<nav class="navbar navbar-default navbar-fixed-top">
			<div class="container-fluid navbar-first">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target=".navbar-collapse" aria-expanded="false">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<a class="navbar-brand" href="index.php"><span style="color:#FF572E;font-weight:bold">J</span>eux <span style="color:#FF572E;font-weight:bold">V</span>idéo <span style="color:#FF572E;font-weight:bold">T</span>ests</a>
				</div>
				<div class="collapse navbar-collapse">
					<ul class="nav navbar-nav">
						<li><a href="gamesall.php">Tous supports</a></li>
						<li><a href="gamespc.php">PC</a></li>
						<li><a href="gamesnswitch.php">N. Switch</a></li>
						<li><a href="gamesps4.php">PS4</a></li>
						<li><a href="gamesxboxone.php">Xbox One</a></li>
						<li><a href="gameswiiu.php">Wii U</a></li>
						<li><a href="games3ds.php">3DS</a></li>
						<li><a href="gamespsvita.php">PS Vita</a></li>
					</ul>
				</div>
			</div>
			<div style="padding-left:145px;" class="collapse navbar-collapse navbar-second">
				<ul class="nav navbar-nav nav-dropdown">
					<li class="dropdown"><a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Old Microsoft <span class="caret"></span></a><ul class="dropdown-menu"><li><a href="gamesxbox360.php">Xbox 360</a></li><li><a href="gamesxbox.php">Xbox</a></li></ul></li>
					<li class="dropdown"><a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Old Sony <span class="caret"></span></a><ul class="dropdown-menu"><li><a href="gamesps3.php">PS3</a></li><li><a href="gamespsp.php">PSP</a></li><li><a href="gamesps2.php">PS2</a></li><li><a href="gamesps1.php">PS1</a></li></ul></li>
					<li class="dropdown"><a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Old Nintendo <span class="caret"></span></a><ul class="dropdown-menu"><li><a href="gameswii.php">Wii</a></li><li><a href="gamesnintendods.php">Nintendo DS</a></li><li><a href="gamesgamecube.php">Gamecube</a></li><li><a href="gamesgba.php">GBA</a></li><li><a href="gamesnintendo64.php">Nintendo 64</a></li><li><a href="gamesgb.php">Game Boy</a></li><li><a href="gamessnes.php">Super Nintendo</a></li></ul></li>
					<li class="dropdown"><a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Sega <span class="caret"></span></a><ul class="dropdown-menu"><li><a href="gamesdreamcast.php">DreamCast</a></li><li><a href="gamessaturn.php">Saturn</a></li><li><a href="gamesmegacd.php">Mega-CD</a></li><li><a href="gamesmegadrive.php">Mega Drive</a></li></ul></li>
				</ul>
			</div>
		</nav>';
		$str = preg_replace('/(?<=>)\s{2,}(?=<)/',"",$str);
		if($oldies != 0){
			$str = preg_replace('/class="dropdown"/','class="dropdown active"',$str,intval($oldies));
			if($oldies > 1)
				$str = preg_replace('/class="dropdown active"(?=.*<li class="dropdown active">)/'," active",$str);
		}
		
		$str = preg_replace('/<li>(?=<a href)/',"<li class='active'>",$str,intval($order));
		if(intval($order) > 1)
			$str = preg_replace("/<li class='active'>(?=.*<li class='active'>)/","<li>",$str);
		
		echo $str;
	}
}

if(!function_exists("getFiltersPanel")){
	function getFiltersPanel($console){
		$str = '<ul style="list-style-type: none; padding:0;overflow:hidden">
				<hr id="hr-sort"></hr>
				<li id="li-sort">
					<span class="label label-warning" style="font-size:1em;">Trier par :</span>
					<select id="sort-select" onchange="loadGames(1)">
						 <option value="date">Date de sortie</option>
						 <option value="noteG" selected>Note Globale</option>
						 <option value="noteP">Note Presse</option>
						 <option value="noteL">Note Lecteurs</option>
						 <option value="nbrnotes">Nombres de notes lecteurs</option>
					</select>
				</li>
				<hr></hr>
				<li>
					<h4><strong><span class="label label-primary">Genres</span></strong></h4>
					<form style="margin-bottom:5px">
						<label class="radio-inline">
							<input type="radio" name="radioGenre" value="or" checked/>Au moins un des genres sélectionnés
						</label>
						<label class="radio-inline">
							<input type="radio" name="radioGenre" value="and"/>Exactement les genres sélectionnés
						</label>
					</form>
					<form class="btn-group" id="genres-form">
						<select id="genres-select" class="form-control" multiple="multiple">
							<option>Action</option><option>Aventure</option><option>RPG</option><option>Sport</option><option>Réflexion</option><option>Plate-Forme</option><option>Shooter</option><option>Stratégie</option><option>Course</option><option>Autres</option><option>FPS</option><option>Simulation</option><option>Puzzle-Game</option><option>Gestion</option><option>Combat</option><option>Shoot\'em Up</option><option>Beat\'em All</option><option>Point\'n Click</option><option>MMO</option><option>Adresse</option><option>Rythme</option><option>Survival-Horror</option><option>Tactique</option><option>Party-Game</option><option>Tir</option><option>Compilation</option><option>Jeu de cartes</option><option>Ludo-Educatif</option><option>Jeu de société</option><option>Infiltration</option><option>Wargame</option><option>Action RPG</option><option>Flipper</option><option>Coaching</option><option>Casse briques</option><option>Création</option><option>Runner</option><option>Visual Novel</option><option>Roguelike</option><option>MMORPG</option><option>Tactical RPG</option><option>Tower Defense</option><option>Open World</option><option>Sandbox</option><option>Hack\'n slash</option><option>TPS</option><option>Dungeon RPG</option><option>City Builder</option><option>Objets cachés</option><option>MOBA</option><option>Management</option><option>Drague</option><option>Film Interactif</option><option>Simulation de vie</option><option>Match 3</option><option>Danse</option><option>Simulation de vol</option><option>Karaoké</option><option>God Game</option><option>4X</option><option>Serious Games</option>
						</select>
						<button type="reset" id="example-reset-button" class="btn btn-default"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
					</form>
				</li>
				<hr></hr>
				<li>
					<h4><strong><span class="label label-primary">Date de sortie</span></strong></h4>
					<b id="min-date" style="margin-right:1em;"></b>
					<input id="date-slider" type="text" style="width:60%;">
					<b id="max-date" style="margin-left:1em;"></b>
				</li>
				<hr></hr>
				<li>
					<h4><strong><span class="label label-primary">Note presse</span></strong></h4>
					<b id="min-noteP" style="margin-right:1em;">0</b>
					<input id="noteP-slider" type="text" style="width:60%;">
					<b id="max-noteP" style="margin-left:1em;">20</b>
				</li>
				<span style="font-size:0.7em;text-align:left">0 correspond aux jeux pas encore notés par la rédaction</span>
				<hr></hr>
				<li>
					<h4><strong><span class="label label-primary">Note lecteurs</span></strong></h4>
					<b id="min-noteL" style="margin-right:1em;">0</b>
					<input id="noteL-slider" type="text" style="width:60%;">
					<b id="max-noteL" style="margin-left:1em;">20</b>
				</li>
				<span style="font-size:0.7em;text-align:left">0 correspond aux jeux n\'ayant pas encore reçu d\'avis lecteurs</span>
				<hr></hr>
				<li>
					<h4><strong><span class="label label-primary">Nombre de notes lecteurs</span></strong></h4>
					<b id="min-nbrNotes" style="margin-right:1em;">0</b>
					<input id="nbrNotes-slider" type="text" style="width:60%;">
					<b id="max-nbrNotes" style="margin-left:1em;"></b>
				</li>
				<hr></hr>';
		$str .= getSidePub();
		echo $str;
	}
}

if(!function_exists("getHeaderPub")){
	function getHeaderPub(){
		
		echo '<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
				<ins class="adsbygoogle hidden-md hidden-lg"
					 style="display:inline-block;width:320px;height:100px"
					 data-ad-client="ca-pub-5470157558733988"
					 data-ad-slot="1309253151"></ins>
				<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
				</script>
						
				<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
				<ins class="adsbygoogle hidden-xs hidden-sm"
					 style="display:inline-block;width:728px;height:90px"
					 data-ad-client="ca-pub-5470157558733988"
					 data-ad-slot="8832519955"></ins>
				<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
				</script>';
	}
}

if(!function_exists("getSidePub")){
	function getSidePub(){
		$str = '<li>
					<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
					<ins class="adsbygoogle"
						 style="display:inline-block;width:300px;height:250px"
						 data-ad-client="ca-pub-5470157558733988"
						 data-ad-slot="8692919159"></ins>
					<script>
					(adsbygoogle = window.adsbygoogle || []).push({});
					</script>
				</li>';

		$str .= '<li>
					<div class="hidden-sm hidden-xs">
						<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
						<ins class="adsbygoogle"
							 style="display:inline-block;width:300px;height:600px"
							 data-ad-client="ca-pub-5470157558733988"
							 data-ad-slot="8468286351"></ins>
						<script>
						(adsbygoogle = window.adsbygoogle || []).push({});
						</script>
					</div>
			</li></ul>';
		return $str;
	}
}

if(!function_exists("getTablePanel")){
	function getTablePanel($console, $brand){
		
		echo '<div class="panel panel-default" id="panel-products">
				<div class="row">
					<div class="form-group form-inline text-center col-xs-6 col-xs-offset-3" style="margin-top:1em">
						<input type="text" id="input-search" class="form-control" placeholder="rechercher un jeu" maxlength="30"/>
						<button type="button" id="btn-search" class="btn btn-default"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></button>
						<button type="button" id="btn-cancel" class="btn btn-default"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
					</div>
				</div>
				<form class="text-center">
					<strong>Exclusivités : </strong>
					<label class="radio-inline">
						<input type="radio" name="radioExclu" value="all" checked>Afficher tous les jeux
					</label>
					<label class="radio-inline">
						<input type="radio" name="radioExclu" value="console">Exclusivités '.$console.'
					</label>
					<label class="radio-inline">
						<input type="radio" name="radioExclu" value="brand">Exclusivités '.$brand.'
					</label>
				</form>
				<div style="margin-top:1em;text-align:center">
					<div id="product-nbr"></div>
					<button type="button" class="btn btn-info btn-xs" aria-label="Left Align" data-toggle="modal" data-target="#modal-sharelink">
						<span class="glyphicon glyphicon glyphicon-share-alt" aria-hidden="true"></span> Partager le résultat
					</button>
				</div>

				<div id="tabledata">
					
				</div>
			</div>';
	}
}

if(!function_exists("getFooterPub")){
	function getFooterPub(){
		echo '<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
				<ins class="adsbygoogle hidden-md hidden-lg"
					 style="display:inline-block;width:320px;height:100px"
					 data-ad-client="ca-pub-5470157558733988"
					 data-ad-slot="1309253151"></ins>
				<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
				</script>
				<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
				<ins class="adsbygoogle hidden-xs hidden-sm"
					 style="display:inline-block;width:728px;height:90px"
					 data-ad-client="ca-pub-5470157558733988"
					 data-ad-slot="8832519955"></ins>
				<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
			</script>';
	}
}

if(!function_exists("getFooter")){
	function getFooter(){
		echo '&copy; 2017 - JVTESTS Tous droits réservés | Webmaster : Badr<br>Suivez-nous sur : <a class="footer-text" target="_blank" href="https://www.facebook.com/jeuxvideotests/">Facebook</a><br>Partenaires : <a class="footer-text" target="_blank" href="http://avenoel.org/">Avenoel</a>';
	}
}

?>


<!doctype html>

<html lang="en">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="img/favicon.png">
  
  <title>Meilleurs jeux vidéo Nintendo 3DS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php getMetaDesc(); ?>
  
  <?php getIncludes(); ?>

  <!--[if lt IE 9]>
  <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  
</head>

<body>
	<?php include_once("ajax/google-analytics.php"); ?>
	
	<div id="wrap">
		
		<?php getNavbar(0,7); ?>

		<div class="text-center div-headerpub">
		
			<?php getHeaderPub(); ?>

		</div>

		<div class="container-fluid" id="main">
		
			<div class="panel panel-default hidden-xs col-md-8 col-md-offset-2" id="div-panelintro">
				<div class="panel-body" style="font-size:1.5em">
					Bienvenue à <strong>jvtests.com</strong> ! Malheureusement le site est down, non pas pour une maintenance, mais parce qu'il n'est pas visité fréquemment par les internautes :'( ...<br>J'en ai conclu que ça ne sert à rien de le garder en ligne, pour éviter les frais d'hébergement et le temps que j'y passe pour ajouter les nouveaux jeux sortis.<br><br>
					Si toutefois, vous voulez que le site reste en ligne, faites le moi savoir sur le 
					<a href="http://www.jeuxvideo.com/forums/42-36-52753726-1-0-1-0-officiel-jvtests-com-le-site-cree-pour-gdc.htm" target="_blank">topic officiel</a> du site et je verrais ce que je pourrais faire selon le nombre de demandes.<br>
					Désolé pour le désagrément, à bientôt :)
				</div>
			</div>
			
		</div>
	
	</div>
	
	<div class="footer"><?php getFooter();?></div>
</body>
</html>
