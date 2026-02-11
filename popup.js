
console.log($("#contentWrapper"));
MutationObserver = window.MutationObserver || window.WebKitMutationObserver;

var editor = document.querySelector('#contentWrapper');


var observer = new MutationObserver(function(mutations, observer) {
var bSup = false;
 $(".debris-content").each(function () {
 if (($(this).text().replace(".","").match(/\d+/)[0] > 100000))
 {
	bSup = true;
	return false;
 }
});

if(bSup)
 {
 if (!$("#debrisdetect").length)
 {
  $("#galaxytable > thead").append('<tr id="debrisdetect"><td style="color: red;">Debris important detecte</td></tr>');
 }
 }
 else
 {
  $("#debrisdetect").empty();
 
 }
});

// define what element should be observed by the observer
// and what types of mutations trigger the callback
observer.observe(editor, {
  subtree: true,
  attributes: true
  //...
});



// chargerComboCountry();


// $( "#selCountry" ).change(function() {
 // chargerComboUnivers($(this).val());
// });

// $( "#btRecherche" ).click(function() {

// if ($("input[name=group1]:checked").val()=="player")
// {
 // chargerJoueur();
// }
// else
// {
 // chargerAlliance();
// }
// });


// function chargerComboCountry() {
    // $.ajax({
        // url: "http://ogfinder.unicorn-hosting.com/service_global.php",
        // data: {
            // type: "pays"
			// },
        // success: function(dat) {
            // var json =dat;
            // $.each(json, function(i, item) {
                // $('#selCountry').append($('<option></option>').val(json[i].id).html(json[i].libelle));
            // });
        // }
    // });
// }

// function chargerAlliance()
// {

// var name = $('#txtRecherche').val();
// var id_uni = $('#selUnivers').find(":selected").val();

// $('#dvContent ul')
    // .find('li')
    // .remove()
    // .end();
	
 // $.ajax({
        // url: "http://ogfinder.unicorn-hosting.com/service_alliance.php",
        // data: {
            // name: name,id_univer:id_uni
			// },
        // success: function(dat) {
            // var json =dat;
			// if (json)
			// {
			// console.log(json);
            // $.each(json[0], function(i, item) {
              // console.log(json[0].planets[i].name);
			// var li = $('<li>').append(json[0].planets[i].name+ ' '+json[0].planets[i].coords);
	
			// if(json[0].planets[i].moon!= null)
			// {
			// li.append(' '+json[0].planets[i].moon);
			// }
			// $('#dvContent ul').append(li);
			
            // });
			// }
			// else
			// {
			// $('#dvinfo').text("0 result");
			// }
        // }
    // });


// }

// function chargerJoueur() {

// var name = $('#txtRecherche').val();
// var id_uni = $('#selUnivers').find(":selected").val();

// $('#dvContent ul')
    // .find('li')
    // .remove()
    // .end();
	
 // $.ajax({
        // url: "http://ogfinder.unicorn-hosting.com/service_player.php",
        // data: {
            // name: name,id_univer:id_uni
			// },
        // success: function(dat) {
            // var json =dat;
			// if (json)
			// {
			// if(json[0].alliance)
			// {
			// $('#dvinfo').html('<a href="#" class="alliance">Alliance : ['+json[0].alliance.tag+']' + json[0].alliance.name+'</a>');
			
			// }
			
            // $.each(json[0].planets, function(i, item) {
              // console.log(json[0].planets[i].name);
			// var li = $('<li class="planets">').append(json[0].planets[i].name+ ' '+json[0].planets[i].coords);
	
			// if(json[0].planets[i].moon!= null)
			// {
			// li.append(' '+json[0].planets[i].moon);
			// }
			// $('#dvContent ul').append(li);
			
            // });
			// }
			// else
			// {
			// $('#dvinfo').text("0 result");
			// }
        // }
    // });
// }

// function chargerComboUnivers(id_country) {

// $('#selUnivers')
    // .find('option')
    // .remove()
    // .end();
	
 // $.ajax({
        // url: "http://ogfinder.unicorn-hosting.com/service_global.php",
        // data: {
            // type: "univers",id:id_country
			// },
        // success: function(dat) {
            // var json =dat;
            // $.each(json, function(i, item) {
                // $('#selUnivers').append($('<option></option>').val(json[i].id).html(json[i].libelle));
            // });
        // }
    // });

// }