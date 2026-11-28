<?php
	header("Location: http://jvtests.com/aurevoir.php");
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
	<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="css/bootstrap.min.css" media="all" type="text/css">
	<link rel="stylesheet" href="css/styleHome.css" media="all" type="text/css" />
	
	<script type="text/javascript">
	
		$(document).ready(function() {
			var timerIn = 200;
			var timerOut = 200;
			
			$('th[data-toggle="tooltip"]').on('click', function () {
				$(this).tooltip('hide')
			})
			
			if($(window).width() > 750){
				$('ul.nav-dropdown>li').hover(function() {
					$(this).find('> .dropdown-menu').stop(true, true).fadeIn(timerIn);
					$(this).addClass('open');
				}, function() {
					$(this).find('> .dropdown-menu').stop(true, true).fadeOut(timerOut);
					$(this).removeClass('open');
				});
			}
			sortCol();
		})
		
		function sortCol(aCol){

			var sort, sortOrder = "desc";
			if(aCol){ // if user clicked a header
				if(aCol == $("#currentCol").text()) // if user clicked same column
					sortOrder = $("#nextSort").text();
				else if(aCol == "label" || aCol == "genres") // user clicked another column (label or genres)
					sortOrder = "asc";
				$("#nextSort").text((sortOrder == "desc") ? "asc" : "desc");
				$("#currentCol").text(aCol);
				sort = aCol;
			}
			else{
				sort = $("#currentCol").text();
				sortOrder = ($("#nextSort").text() == "desc") ? "asc" : "desc";
			}
			$.ajax({
				type: "POST",
				url: "ajax/loadConsoles.php",
				cache: false,
				data:{
					IdCol:sort,
					sortOrder:sortOrder
				},
				success: function(result){
					$("#tabledata").html(result);
					$('th[data-toggle="tooltip"]').tooltip({
						animated: 'fade',
						placement: 'top',
						html: true,
						container : 'body',
						trigger : 'hover'
					});
				}
			})
		}
	
	</script>

  <!--[if lt IE 9]>
  <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  
	<div style="display:none">
		<span id="currentCol">metascore</span>
		<span id="nextSort">asc</span>
	</div>
	
<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1687500084885069'); // Insert your pixel ID here.
fbq('track', 'PageView');
</script>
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
			<h2 class="main-title"><strong>Jeux Vidéo Tests</strong></h2>

		</div>

		<div class="container-fluid" id="main">
		
			<div class="panel panel-default hidden-xs col-md-8 col-md-offset-2" id="div-panelintro">
				<div class="panel-body" id="panel-intro">
					Bienvenue à <strong>jvtests.com</strong> ! Un site web qui reprend les appréciations des jeux vidéo attribuées par les membres de la rédaction et les avis lecteurs du très bon <strong>jeuxvideo.com</strong> ! Bonne navigation <img src="img/noelshack.jpg"/>
				</div>
			</div>
			
			<div class="row" id="main-row">
				<div class="col-md-10 col-md-offset-1">
					<div id="tabledata" style="margin-top:1em;background-color:white">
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
