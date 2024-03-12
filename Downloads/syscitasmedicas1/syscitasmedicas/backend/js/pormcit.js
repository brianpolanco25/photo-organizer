    // Obtener el formulario y el campo de entrada de la Hora Inicial
const formulario = document.getElementById("po88j");
const horaInicialInput = document.getElementById("ourini");
// Agregar un evento de envío al formulario
formulario.addEventListener("submit", function(event) {
  // Obtener el valor del campo de entrada de la Hora Inicial
  const ourini = horaInicialInput.value;

  // Validar si la Hora Inicial es igual a 0 o está vacía
  if (ourini === "" || ourini === "00:00") {
    // Mostrar una alerta personalizada con SweetAlert
   swal("¡Error!", "La Hora Inicial no puede estar en 0 o estar vacía.", "error"); 
    // Prevenir que el formulario se envíe
    event.preventDefault();
  } else {
    // Obtener la hora máxima permitida (por ejemplo, 18:00)
    const horaMaxima = "22:00";
    // Comparar la Hora Inicial con la hora máxima permitida
    if (ourini > horaMaxima) {
      // Mostrar una alerta personalizada con SweetAlert
      swal("¡Error!", "La Hora Inicial no puede ser mayor que las 22:00.", "error"); 
      // Prevenir que el formulario se envíe
      event.preventDefault();
    }
  }
});