// JavaScript Document
$('#button').change(function(){
	   var string =   $("#button option:selected").text()
	 
	   $.post('state.php', {string:string}, function(data){
				$('#feedback').html(data);					
													  
	  });
});