<?php
	include_once("config.php");
?>

<!doctype html>

<html lang="en">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/png" href="img/favicon.png">
  
  <title>Meilleurs jeux vidéo Nintendo DS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php getMetaDesc(); ?>
  
  <?php getIncludes(); ?>

  <!--[if lt IE 9]>
  <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  
  <?php getHiddenDiv("gamesnintendods"); ?>
  


<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1687500084885069&ev=PageView&noscript=1"
/></noscript>
<!-- DO NOT MODIFY -->
<!-- End Facebook Pixel Code -->

</head>

<body>
	<?php include_once("ajax/google-analytics.php"); ?>
	
	<div id="wrap">
		
		<?php getNavbar(3,16); ?>

		<div class="text-center div-headerpub">
		
			<?php getHeaderPub(); ?>
			<h2 class="main-title"><strong>Meilleurs jeux vidéo NDS</strong></h2>

		</div>

		<div class="container-fluid" id="main">
		
			<div class="panel panel-default hidden-xs col-md-8 col-md-offset-2" id="div-panelintro">
				<div class="panel-body text-center" id="panel-intro">
					Bienvenue à <strong>jvtests.com</strong> ! Un site web qui reprend les appréciations des jeux vidéo attribuées par les membres de la rédaction et les avis lecteurs du très bon <strong>jeuxvideo.com</strong> ! Bonne navigation <img src="img/noelshack.jpg"/>
				</div>
			</div>
			
			<div class="row" style="margin-top:40px">
				<div class="col-md-3 col-md-offset-1">

					<div class="panel panel-default text-center" id="panel-filters">
						<?php getFiltersPanel("gamespc"); ?>
					</div>
					
				</div>
				
				<div class="col-md-7">
					<?php getTablePanel("NDS", "Nintendo"); ?>
				</div>
			</div>
			
			<div class="text-center" style="margin-bottom:40px">
				<?php getFooterPub(); ?>
			</div>
		</div>
	
	</div>
	
	<div class="footer"><?php getFooter();?></div>
</body>
</html>
