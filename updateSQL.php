<?php

	ini_set("max_execution_time",40000);
	
	$connec = mysqli_connect("localhost","badroot","toorbadr", "jvc_test_page");
	mysqli_set_charset($connec,"utf8");
	
	$sQuery = file_get_contents('updateNotes.txt');
	$arrQuery = explode(";", $sQuery);
	
	foreach($arrQuery as $query){
		if(!empty($query))
			custom_query($connec,$query);
	}

	file_put_contents("updateNotes.txt","");
	if(isset($connec)) mysqli_close($connec);
	
	function custom_query($c, $query){
		if($res = mysqli_query($c, $query))
			return $res;
		else{
			echo "Query Error : ".mysqli_error($c);
			return false;
		}
	}
	
?>