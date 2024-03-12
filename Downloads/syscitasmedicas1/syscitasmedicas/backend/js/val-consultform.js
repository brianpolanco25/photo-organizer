function validarFormulario() {
           // var nombre = document.getElementById("nombre").value;
            var nomconsul = document.getElementById("nomconsul").value;
            var descconsul = document.getElementById("descconsul").value;
           
            // var numpati = document.getElementById("numpati").value;
            

            var errorName = document.getElementById("error-name");
            var errorDescrip = document.getElementById("error-discrp");
            
           // var errorPassword = document.getElementById("error-number");

            if (nomconsul === "" || descconsul === "") {

                errorName.innerHTML = "El campo es obligatorio.";
                errorDescrip.innerHTML = "El campo es obligatorio.";
                
                return false;
            }else {
                errorName.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorDescrip.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                
            }
           

            return true;
        }