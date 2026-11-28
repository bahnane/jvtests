<?php
	include_once("config.php");
	/*Db_connect($con);
	
	$from = "
		SELECT * from gamespc
		UNION
		SELECT * from gamesnswitch
		UNION
		SELECT * from gamesps4
		UNION
		SELECT * from gamesxboxone
		UNION
		SELECT * from gameswiiu
		UNION
		SELECT * from games3ds
		UNION
		SELECT * from gamespsvita
		UNION
		SELECT * from gamesxbox360
		UNION
		SELECT * from gamesxbox
		UNION
		SELECT * from gamesps3
		UNION
		SELECT * from gamespsp
		UNION
		SELECT * from gamesps2
		UNION
		SELECT * from gamesps1
		UNION
		SELECT * from gameswii
		UNION
		SELECT * from gamesnintendods
		UNION
		SELECT * from gamesgamecube
		UNION
		SELECT * from gamesgba
		UNION
		SELECT * from gamesnintendo64
		UNION
		SELECT * from gamesgb
		UNION
		SELECT * from gamessnes
		UNION
		SELECT * from gamesdreamcast
		UNION
		SELECT * from gamessaturn
		UNION
		SELECT * from gamesmegacd
		UNION
		SELECT * from gamesmegadrive
	";
	
	$query = "select (select MIN(date) from (".$from.") A where date > '1950-01-01') as minDate, MAX(date) as maxDate
	FROM(".$from.") U";
	
	$res = custom_query($con, $query);
	$d = mysqli_fetch_assoc($res);
	if(isset($con)) mysqli_close($con);*/
?>

<!doctype html>

<html lang="en">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="img/favicon.png">
  
  <title>Meilleurs jeux vidéo de tous les temps</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Retrouver l\'ancienne page de tests de jeuxvideo.com : PC, PS4, Xbox One, Nintendo Switch, Wii U, PS Vita, 3DS">
  
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
	<script src="js/bootstrap.min.js" type="text/javascript"></script>
	<script src="js/bootstrap-slider.min.js" type="text/javascript"></script>
	<script src="js/bootstrap-multiselect.js" type="text/javascript"></script>
	<script src="js/scriptAll.js" type="text/javascript"></script>
	<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="css/bootstrap.min.css" media="all" type="text/css">
	<link rel="stylesheet" href="css/bootstrap-slider.min.css" media="all" type="text/css" />
	<link rel="stylesheet" href="css/bootstrap-multiselect.css" media="all" type="text/css" />
	<link rel="stylesheet" href="css/style.css" media="all" type="text/css" />
	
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
	</div>

  <!--[if lt IE 9]>
  <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  
	<div style="display:none">
		<span id="idConsole">gamesall</span>
		<span id="minDate">1980</span>
		<span id="maxDate">2017</span>
		<span id="currentCol">noteG</span>
		<span id="nextSort">asc</span>
	</div>
	


<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1687500084885069&ev=PageView&noscript=1"
/></noscript>
<!-- DO NOT MODIFY -->
<!-- End Facebook Pixel Code -->

  
</head>

<body>
	<?php //include_once("ajax/google-analytics.php"); ?>
	
	<div id="wrap">
		
		<nav class="navbar navbar-default navbar-fixed-top">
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
						<li class="active"><a href="gamesall.php">Tous supports</a></li>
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
		</nav>

		<div class="text-center div-headerpub">
		
			<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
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
			</script>
			<h2 class="main-title"><strong>Meilleurs jeux vidéo de tous les temps</strong></h2>

		</div>

		<div class="container-fluid" id="main">
		
			<div class="panel panel-default hidden-xs col-md-8 col-md-offset-2" id="div-panelintro">
				<div class="panel-body text-center" id="panel-intro">
					Bienvenue à <strong>jvtests.com</strong> ! Un site web qui reprend les appréciations des jeux vidéo attribuées par les membres de la rédaction et les avis lecteurs du très bon <strong>jeuxvideo.com</strong> ! Bonne navigation <img src="img/noelshack.jpg"/>
				</div>
			</div>
			
			<div class="row" id="main-row">
				<div class="col-md-3 col-md-offset-1">

					<div class="panel panel-default text-center" id="panel-filters">
						<ul style="list-style-type: none; padding:0;overflow:hidden">
							<hr id="hr-sort"></hr>
							<li id="li-sort">
								<span class="label label-warning" style="font-size:1em;">Trier par :</span>
								<select id="sort-select" onchange="loadGames(1)">
									 <option value="noteG" selected>Note Globale</option>
									 <option value="noteP">Note Presse</option>
									 <option value="noteL">Note Lecteurs</option>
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
										<option>Action</option><option>Aventure</option><option>RPG</option><option>Sport</option><option>Réflexion</option><option>Plate-Forme</option><option>Shooter</option><option>Stratégie</option><option>Course</option><option>Autres</option><option>FPS</option><option>Simulation</option><option>Puzzle-Game</option><option>Gestion</option><option>Combat</option><option>Shoot'em Up</option><option>Beat'em All</option><option>Point'n Click</option><option>MMO</option><option>Adresse</option><option>Rythme</option><option>Survival-Horror</option><option>Tactique</option><option>Party-Game</option><option>Tir</option><option>Compilation</option><option>Jeu de cartes</option><option>Ludo-Educatif</option><option>Jeu de société</option><option>Infiltration</option><option>Wargame</option><option>Action RPG</option><option>Flipper</option><option>Coaching</option><option>Casse briques</option><option>Création</option><option>Runner</option><option>Visual Novel</option><option>Roguelike</option><option>MMORPG</option><option>Tactical RPG</option><option>Tower Defense</option><option>Open World</option><option>Sandbox</option><option>Hack'n slash</option><option>TPS</option><option>Dungeon RPG</option><option>City Builder</option><option>Objets cachés</option><option>MOBA</option><option>Management</option><option>Drague</option><option>Film Interactif</option><option>Simulation de vie</option><option>Match 3</option><option>Danse</option><option>Simulation de vol</option><option>Karaoké</option><option>God Game</option><option>4X</option><option>Serious Games</option>
									</select>
									<button type="reset" id="example-reset-button" class="btn btn-default"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
								</form>
							</li>
							<hr></hr>
							<li>
								<h4><strong><span class="label label-primary">Date de sortie</span></strong></h4>
								<b id="min-date" style="margin-right:1em;">1980</b>
								<input id="date-slider" type="text" style="width:60%;">
								<b id="max-date" style="margin-left:1em;">2017</b>
							</li>
							<hr></hr>
							<li>
								<h4><strong><span class="label label-primary">Note rédaction</span></strong></h4>
								<b id="min-noteP" style="margin-right:1em;">0</b>
								<input id="noteP-slider" type="text" style="width:60%;">
								<b id="max-noteP" style="margin-left:1em;">20</b>
							</li>
							<span style="font-size:0.7em">0 correspond aux jeux pas encore notés par la rédaction</span>
							<hr></hr>
							<li>
								<h4><strong><span class="label label-primary">Note lecteurs</span></strong></h4>
								<b id="min-noteL" style="margin-right:1em;">0</b>
								<input id="noteL-slider" type="text" style="width:60%;">
								<b id="max-noteL" style="margin-left:1em;">20</b>
							</li>
							<span style="font-size:0.7em">0 correspond aux jeux n'ayant pas encore reçu d'avis lecteurs</span>
							<hr></hr>
							<li>
								<h4><strong><span class="label label-primary">Nombre de notes lecteurs</span></strong></h4>
								<b id="min-nbrNotes" style="margin-right:1em;">0</b>
								<input id="nbrNotes-slider" type="text" style="width:60%;">
								<b id="max-nbrNotes" style="margin-left:1em;">5000</b>
							</li>
							<hr></hr>
							<li>
								<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
								<ins class="adsbygoogle"
									 style="display:inline-block;width:300px;height:250px"
									 data-ad-client="ca-pub-5470157558733988"
									 data-ad-slot="8692919159"></ins>
								<script>
								(adsbygoogle = window.adsbygoogle || []).push({});
								</script>
							</li>
							<li>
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
							</li>
						</ul>
					</div>
					
				</div>
				
				<div class="col-md-7">
					<div class="panel panel-default" id="panel-products">
						<div style="margin-top:1em;text-align:center">
							<div id="product-nbr"></div>
							<button type="button" class="btn btn-info btn-xs" aria-label="Left Align" data-toggle="modal" data-target="#modal-sharelink">
								<span class="glyphicon glyphicon glyphicon-share-alt" aria-hidden="true"></span> Partager le résultat
							</button>
						</div>

						<div id="tabledata">
							
						</div>
					</div>
				</div>
			</div>
			
			<div class="text-center div-footerpub">
				<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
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
				</script>
			</div>
		</div>
	
	</div>
	
	<div class="footer">&copy; 2017 - JVTESTS Tous droits réservés | Webmaster : Badr<br>Suivez-nous sur : <a class="footer-text" target="_blank" href="https://www.facebook.com/jeuxvideotests/">Facebook</a><br>Partenaires : <a class="footer-text" target="_blank" href="http://avenoel.org/">Avenoel</a> | <a class="footer-text" target="_blank" href="https://jvscript.io/">jvscript.io</a></div>
</body>
</html>
