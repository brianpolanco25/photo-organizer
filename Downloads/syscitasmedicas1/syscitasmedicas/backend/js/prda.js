$(function(){

	// Lista de docente
	$.post( '../../frontend/functions/consult.php').done( function(respuesta)
	{
		$( '#consul').html( respuesta );
	});
	
	
	// Lista de Ciudades
	$( '#consul').change( function()
	{
		var el_continente = $(this).val();
		// Lista de Paises
		$.post( '../../frontend/functions/meddic.php', { continente: el_continente} ).done( function( respuesta )
		{
			$( '#medic').html( respuesta );
		});

	});




	// Lista de Ciudades


	// Lista de Ciudades


	

})
