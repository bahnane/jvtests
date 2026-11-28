$(document).ready(function() {
	// *********************** MultiSelect Initialisation ***********************
	
	var timerIn = 200;
	var timerOut = 200;
	
	if($(window).width() > 750){
		$('ul.nav-dropdown>li').hover(function() {
			$(this).find('> .dropdown-menu').stop(true, true).fadeIn(timerIn);
			$(this).addClass('open');
		}, function() {
			$(this).find('> .dropdown-menu').stop(true, true).fadeOut(timerOut);
			$(this).removeClass('open');
		});
	}
	
	$('#modal-sharelink').on('show.bs.modal', function (e) {
		$('#p-linktoshare').html("<strong>Copier le lien suivant : </strong><br><br><a href='"+getLinkToShare()+"' target='_blank'>"+getLinkToShare()+"</a>");
	});
	
	$('input:radio[name=radioGenre]').change(function() {
		loadGames(1);
    });
	$('#btn-search').click(function(){
		if($("#input-search").val() != ""){
			$('#isSearch').text("1");
			loadGames(1);
		}
	});
	$('#btn-cancel').click(function(){
		$("#input-search").val("");
		if($("#isSearch").text() == "1"){
			$('#isSearch').text("0");
			loadGames(1);
		}
	});
	$("#input-search").keyup(function(e){
		if($("#input-search").val() != ""){
			var code = e.keyCode || e.which;
			if(code == 13){
				$('#isSearch').text("1");
				loadGames(1);
			}
		}
	});
	
	var minDate = parseInt($('#minDate').text()); $("#min-date").text(minDate);
	var maxDate = parseInt($('#maxDate').text()); $('#max-date').text(maxDate);
	var maxNoteP = parseInt($('#maxNoteP').text());
	var maxNoteL = parseFloat($('#maxNoteL').text());
	var maxNbrNotes = parseInt($('#maxNbrNotes').text()); $('#max-nbrNotes').text(maxNbrNotes);
	
	// *********************** Multiselect Initialisation ***********************
	
	$('#genres-select').multiselect({
		maxHeight: 300,
		buttonWidth: '160px',
		onDropdownShow: function(event) {
			var menu = $(event.currentTarget).find(".dropdown-menu");
			menu.css("width", 200);
		},
		onChange: function(option, checked, select) {
			var selectedOptions = $('#genres-select option:selected');
			if (selectedOptions.length >= 4) {
				// Disable all other checkboxes.
				var nonSelectedOptions = $('#genres-select option').filter(function() {
					return !$(this).is(':selected');
				});

				nonSelectedOptions.each(function() {
					var input = $('input[value="' + $(this).val() + '"]');
					input.prop('disabled', true);
					input.parent('li').addClass('disabled');
				});
			}
			else {
				// Enable all checkboxes.
				$('#genres-select option').each(function() {
					var input = $('input[value="' + $(this).val() + '"]');
					input.prop('disabled', false);
					input.parent('li').addClass('disabled');
				});
			}
			loadGames(1);
		}
	});
	$('#genres-form').on('reset', function() {
		$('#genres-select option:selected').each(function() {
			$(this).prop('selected', false);
		})

		$('#genres-select').multiselect('refresh');
		loadGames(1);
	});
	
	// *********************** Sliders Initialisation ***********************

	$("#noteP-slider").slider({
		min: 0,
		max: 20,
		range: true,
		value:[0, 20],
		step:1,
		tooltip:"hide"
	});
	
	$("#noteL-slider").slider({
		min: 0,
		max: 20,
		range: true,
		value:[0, 20],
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
		min: 0,
		max: maxNbrNotes,
		range: true,
		value:[0, maxNbrNotes],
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

function getLinkToShare(){
	var idConsole = $("#idConsole").text();
	var url = "";
	if($(window).width() <= 750 && !currentCol)
		var sort = $("#sort-select").val();
	else
		var sort = $("#currentCol").text();
	
	var nextSort = $("#nextSort").text();
	var radioGenre = $('input[name="radioGenre"]:checked').val();
	var date = $('#date-slider').slider('getValue');
	var nbrNotes = $('#nbrNotes-slider').slider('getValue');
	var noteL = $('#noteL-slider').slider('getValue');
	var noteP = $('#noteP-slider').slider('getValue');
	var search = document.getElementById("input-search").value;
	var genre = $('#genres-select').val();
	
	url = url + "idConsole=" + idConsole + "&nextsort="+nextSort+"&radioGenre="+radioGenre+"&sort="+sort+"&mindate="+date[0]+"&maxdate="+date[1]+"&minnotel="+noteL[0]+"&maxnotel="+noteL[1]+"&minnotep="+noteP[0]+"&maxnotep="+noteP[1]+"&minnbrnotes="+nbrNotes[0]+"&maxnbrnotes="+nbrNotes[1];
	
	if(search && $('#isSearch').text() == "1")
		url = url + "&search="+search;
	
	if(genre){
		genre = genre.join(",");
		url = url + "&genre="+genre;
	}
	url = url.replace(/'/g, "%27");
	return "http://jvtests.com/"+idConsole+".php?"+encodeURIComponent(url);
}

function loadGames(pageId,currentCol){
	
	// get Params if existing
	var noteL = $('#noteL-slider').slider('getValue');
	var genre = $('#genres-select').val();
	if(!genre) genre = "null";
	
	var arrConsoles = ["index","gamesall","gamespc","gamesxbox","gamesxbox360","gamesxboxone","gamesps1","gamesps2","gamesps3","gamesps4","gamespsp","gamespsvita","gamessaturn","gamesdreamcast","gamesmegacd","gamesmegadrive","gamesnintendods","gamesnintendo64","games3ds","gamesnswitch","gamesgamecube","gamesgb","gamesgba","gamessnes","gameswii","gameswiiu"];
	var arrCols = ["noteL","noteP","noteG","genres","nbrnotes","date","label"];
	
	var GidConsole = getParam("idConsole");
	if (GidConsole && $.inArray(GidConsole,arrConsoles) != -1){
		var Gsearch = getParam("search");
		if(Gsearch){
			$("#input-search").val(Gsearch);
			$('#isSearch').text("1");
		}
		var Gsort = getParam("sort");
		if(Gsort && $.inArray(Gsort,arrCols) != -1)
			$("#currentCol").text(Gsort);
		var Gnextsort = getParam("nextsort");
		if(Gnextsort && $.inArray(Gnextsort,["asc","desc"]) != -1)
			$("#nextSort").text(Gnextsort);
		var GradioGenre = getParam("radioGenre");
		if(GradioGenre && $.inArray(GradioGenre,["and","or"]) != -1)
			$('input:radio[name="radioGenre"]').filter('[value="'+GradioGenre+'"]').prop('checked', true);
		var Ggenre = getParam("genre");
		if(Ggenre && Ggenre.split(",").length <= 4)
			$('#genres-select').multiselect('select', Ggenre.split(","));

		var Gmindate = getParam("mindate");
		var Gmaxdate = getParam("maxdate");
		if(/^[0-9]+$/.test(Gmindate) && /^[0-9]+$/.test(Gmaxdate)){
			Gmindate = parseInt(Gmindate);
			Gmaxdate = parseInt(Gmaxdate);
			$("#date-slider").slider("setValue",[Gmindate,Gmaxdate],true,false);
		}
		var GminnbrNotes = getParam("minnbrnotes");
		var GmaxnbrNotes = getParam("maxnbrnotes");
		if(/^[0-9]+$/.test(GminnbrNotes) && /^[0-9]+$/.test(GmaxnbrNotes)){
			GminnbrNotes = parseInt(GminnbrNotes);
			GmaxnbrNotes = parseInt(GmaxnbrNotes);
			$("#nbrNotes-slider").slider("setValue",[GminnbrNotes,GmaxnbrNotes],true,false);
		}
		var GminnoteL = getParam("minnotel");
		var GmaxnoteL = getParam("maxnotel");
		if(/^[0-9]+(\.[0-9]+)?$/.test(GminnoteL) && /^[0-9]+(\.[0-9]+)?$/.test(GmaxnoteL)){
			GminnoteL = parseFloat(GminnoteL);
			GmaxnoteL = parseFloat(GmaxnoteL);
			$("#noteL-slider").slider("setValue",[GminnoteL,GmaxnoteL],true,false);
		}
		var GminnoteP = getParam("minnotep");
		var GmaxnoteP = getParam("maxnotep");
		if(/^[0-9]+$/.test(GminnoteP) && /^[0-9]+$/.test(GmaxnoteP)){
			GminnoteP = parseInt(GminnoteP);
			GmaxnoteP = parseInt(GmaxnoteP);
			$("#noteP-slider").slider("setValue",[GminnoteP,GmaxnoteP],true,false);
		}
		//var GsortOrder = getParam("sortOrder");
	}

	// get Hidden Div values
	var idConsole = $("#idConsole").text();
	var minDate = $("#minDate").text();
	var maxDate = $("#maxDate").text();
	var maxNoteP = $("#maxNoteP").text();
	var maxNoteL = $("#maxNoteL").text();
	var maxNbrNotes = $("#maxNbrNotes").text();
	
	// get Other filters values
	var sort, sortOrder = "desc";

	if($(window).width() <= 750 && !currentCol)
		sort = $("#sort-select").val();
	else if(currentCol){ // if user clicked a header
		if(currentCol == $("#currentCol").text()) // if user clicked same column
			sortOrder = $("#nextSort").text();
		else if(currentCol == "label" || currentCol == "genres") // user clicked another column (label or genres)
			sortOrder = "asc";
		$("#nextSort").text((sortOrder == "desc") ? "asc" : "desc");
		$("#currentCol").text(currentCol);
		sort = currentCol;
	}
	else{
		sort = $("#currentCol").text();
		sortOrder = ($("#nextSort").text() == "desc") ? "asc" : "desc";
	}
	
	var search = document.getElementById("input-search").value;
	if(!search || $('#isSearch').text() == "0") search = "null";
	
	var genre = $('#genres-select').val();
	if(!genre) genre = "null";
	
	var radioGenre = $('input[name="radioGenre"]:checked').val();
	
	var date = $('#date-slider').slider('getValue');
	var nbrNotes = $('#nbrNotes-slider').slider('getValue');
	var noteL = $('#noteL-slider').slider('getValue');
	var noteP = $('#noteP-slider').slider('getValue');
	
	$("#product-nbr").fadeIn(400).html('<img src="img/loading.gif" /> Loading');
	$.ajax({
		type: "POST",
		url: "ajax/loadGames.php",
		cache: false,
		data:{
			page:pageId,
			idConsole:idConsole,
			search:search,
			sort:sort,
			genre:genre,
			radioGenre: radioGenre,
			date:date,
			nbrNotes:nbrNotes,
			noteL:noteL,
			noteP:noteP,
			sortOrder:sortOrder,
			minDate:minDate,
			maxDate:maxDate,
			maxNoteP:maxNoteP,
			maxNoteL:maxNoteL,
			maxNbrNotes:maxNbrNotes
		},
		success: function(result){
			//console.log(data);
			var count = parseInt(result);
			if(isNaN(count)) count = 0;
			$("#product-nbr").text(count + " Jeux trouvés");
			result = result.replace(/\d+/,"");
			$("#tabledata").html(result);
			$('a[data-toggle="tooltip"]').tooltip({
				animated: 'fade',
				placement: 'right',
				html: true
			});
			if(GidConsole && $.inArray(GidConsole,arrConsoles)!= -1)
				history.pushState(null, null, GidConsole+'.php');
		},
		error:function(error,status,message){
			console.log(error);
			console.log(status);
			console.log(message);
		}
	})

}

function getParam(name) {
    var url = decodeURIComponent(window.location.href);
    name = name.replace(/[\[\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
        results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
}

function getValue(a,b){
	if(a)
		return a;
	else if(b)
		return b;
}








