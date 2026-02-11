
$( "#selCountry" ).change(function() {
 chargerComboUnivers($(this).val());
});

// Saves options to chrome.storage
function save_options() {
  var id_country = $('#selCountry option:selected').val();
  var id_univers = $('#selUnivers option:selected').val();
  chrome.storage.sync.set({
    id_country: id_country,
    id_univers: id_univers
  }, function() {
  console.log(id_country+"  "+id_univers);
  
  
    // Update status to let user know options were saved.
    var status = document.getElementById('status');
    status.textContent = 'Options saved.';
    setTimeout(function() {
      status.textContent = '';
    }, 750);
  });
}

// Restores select box and checkbox state using the preferences
// stored in chrome.storage.
function restore_options() {


  chrome.storage.sync.get({
    id_country: '0',
    id_univers: '0'
  }, function(items) {
  
  chargerComboCountry(items.id_country);
  chargerComboUnivers(items.id_country,items.id_univers);
	  console.log(items.id_country+"  "+items.id_univers);	  
  });
  

  
  
}


function chargerComboCountry(id_def) {
    $.ajax({
        url: "http://ogfinder.unicorn-hosting.com/service_global.php",
        data: {
            type: "pays"
			},
        success: function(dat) {
            var json =dat;
            $.each(json, function(i, item) {
                $('#selCountry').append($('<option></option>').val(json[i].id).html(json[i].libelle));
            });
			$('#selCountry').val(id_def);
        }
    });
}

function chargerComboUnivers(id_country,id_def) {

$('#selUnivers')
    .find('option')
    .remove()
    .end();
	
 $.ajax({
        url: "http://ogfinder.unicorn-hosting.com/service_global.php",
        data: {
            type: "univers",id:id_country
			},
        success: function(dat) {
            var json =dat;
            $.each(json, function(i, item) {
                $('#selUnivers').append($('<option></option>').val(json[i].id).html(json[i].libelle));
            });			
			$('#selUnivers').val(id_def);
        }
    });

}

document.addEventListener('DOMContentLoaded', restore_options);
document.getElementById('save').addEventListener('click',
    save_options);