$(document).ready(function() {
	// *********************** MultiSelect Initialisation ***********************
	
	var minDate = parseInt($('#minDate').text());
	var maxDate = parseInt($('#maxDate').text());
	var minNoteP = parseInt($('#minNoteP').text());
	var maxNoteP = parseInt($('#maxNoteP').text());
	var minNoteL = parseFloat($('#minNoteL').text());
	var maxNoteL = parseFloat($('#maxNoteL').text());
	var minNbrNotes = parseInt($('#minNbrNotes').text());
	var maxNbrNotes = parseInt($('#maxNbrNotes').text());
	
	/*$('#multiselectgenres').multiselect({
		maxHeight: 300,
		buttonWidth: '150px',
		onDropdownShow: function(event) {
			var menu = $(event.currentTarget).find(".dropdown-menu");
			menu.css("width", 200);
		},
		onChange: function(option, checked, select) {
			loadGames(1);
		}
	});
	$('#reset-form').on('reset', function() {
		$('#multiselectgenres option:selected').each(function() {
			$(this).prop('selected', false);
		})

		$('#multiselectgenres').multiselect('refresh');
		loadGames(1);
	});*/
	
	// *********************** Sliders Initialisation ***********************

	$("#noteP-slider").slider({
		min: minNoteP,
		max: maxNoteP,
		range: true,
		value:[minNoteP, maxNoteP],
		step:1,
		tooltip:"hide"
	});
	
	$("#noteL-slider").slider({
		min: minNoteL,
		max: maxNoteL,
		range: true,
		value:[minNoteL, maxNoteL],
		step:0.1,
		tooltip:"hide"
	});
	
	$("#date-slider").slider({
		min: minDate,
		max: maxDate,
		range: true,
		value:[minDate, maxDate],
		step:1,
		tooltip:"hide"
	});
	
	$("#nbrNotes-slider").slider({
		min: minNbrNotes,
		max: maxNbrNotes,
		range: true,
		value:[minNbrNotes, maxNbrNotes],
		step:10,
		tooltip:"hide"
	});
	
	$("#nbrNotes-slider").on("slide", function(slideEvt) {
		$("#min-nbrNotes").text(String(slideEvt.value).split(',')[0]);
		$("#max-nbrNotes").text(String(slideEvt.value).split(',')[1]);
	});
	$("#nbrNotes-slider").on("slideStop", function(slideEvt) {
		$("#min-nbrNotes").text(String(slideEvt.value).split(',')[0]);
		$("#max-nbrNotes").text(String(slideEvt.value).split(',')[1]);
		loadGames(1);
	});
	
	$("#noteL-slider").on("slide", function(slideEvt) {
		$("#min-noteL").text(String(slideEvt.value).split(',')[0]);
		$("#max-noteL").text(String(slideEvt.value).split(',')[1]);
	});
	$("#noteL-slider").on("slideStop", function(slideEvt) {
		$("#min-noteL").text(String(slideEvt.value).split(',')[0]);
		$("#max-noteL").text(String(slideEvt.value).split(',')[1]);
		loadGames(1);
	});
	
	$("#noteP-slider").on("slide", function(slideEvt) {
		$("#min-noteP").text(String(slideEvt.value).split(',')[0]);
		$("#max-noteP").text(String(slideEvt.value).split(',')[1]);
	});
	$("#noteP-slider").on("slideStop", function(slideEvt) {
		$("#min-noteP").text(String(slideEvt.value).split(',')[0]);
		$("#max-noteP").text(String(slideEvt.value).split(',')[1]);
		loadGames(1);
	});
	
	$("#date-slider").on("slide", function(slideEvt) {
		$("#min-date").text(String(slideEvt.value).split(',')[0]);
		$("#max-date").text(String(slideEvt.value).split(',')[1]);
	});
	$("#date-slider").on("slideStop", function(slideEvt) {
		$("#min-date").text(String(slideEvt.value).split(',')[0]);
		$("#max-date").text(String(slideEvt.value).split(',')[1]);
		loadGames(1);
	});
	
	loadGames(1);
	
});

function loadGames(pageId,currentCol){
	
	var sortOrder = "desc";
	var sort = $("#sort-select").val();

	if(currentCol){ // if user clicked a header
		if(currentCol == $("#currentCol").text()) // if user clicked same column
			sortOrder = $("#nextSort").text();
		else if(currentCol == "label" || currentCol == "genres") // user clicked another column (label or genres)
			sortOrder = "asc";
		$("#nextSort").text((sortOrder == "desc") ? "asc" : "desc");
		$("#currentCol").text(currentCol);
		sort = currentCol;
	}

	$("#product-nbr").fadeIn(400).html('<img src="img/loading.gif" /> Loading');
	
	var search = document.getElementById("input-search").value;
	if(!search) search = "null";
	
	var genre = $("#genres-select option:selected").text();
	
	if(genre.includes("Tous"))
		genre = "null";
	
	var date = $('#date-slider').slider('getValue');
	var nbrNotes = $('#nbrNotes-slider').slider('getValue');
	var noteL = $('#noteL-slider').slider('getValue');
	var noteP = $('#noteP-slider').slider('getValue');
	
	/*console.log("Page : ",pageId);
	console.log("sort : ",sort);
	console.log("genre : ",genre);
	console.log("date : ",date);
	console.log("nbrNotes : ",nbrNotes);
	console.log("noteL : ",noteL);
	console.log("noteP : ",noteP);*/
	
	$.ajax({
		type: "POST",
		url: "ajax/loadGames.php",
		cache: false,
		data:{
			page:pageId,
			search:search,
			sort:sort,
			genre:genre,
			date:date,
			nbrNotes:nbrNotes,
			noteL:noteL,
			noteP:noteP,
			sortOrder:sortOrder
		},
		success: function(result){
			//console.log(result);
			var count = parseInt(result);
			if(isNaN(count)) count = 0;
			$("#product-nbr").text(count + " Jeux trouvés");
			result = result.replace(/\d+/,"");
			$("#tabledata").html(result);
		}
	});
}








