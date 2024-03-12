function validarFormulario() {
           // var nombre = document.getElementById("nombre").value;
            var nommedic = document.getElementById("nommedic").value;
            var nummedic = document.getElementById("nummedic").value;
            var telemedic = document.getElementById("telemedic").value;
           
            var direcmedic = document.getElementById("direcmedic").value;
           
            // var numpati = document.getElementById("numpati").value;
            

            var errorName = document.getElementById("error-name");
            var errorNumber = document.getElementById("error-number");
            var errorFono = document.getElementById("error-fono");
           
          
            var errorDirec = document.getElementById("error-direc");
           // var errorPassword = document.getElementById("error-number");

            if (nommedic === "" || nummedic === "" || telemedic === "" || direcmedic === "" ) {

                errorName.innerHTML = "El campo es obligatorio.";
                errorNumber.innerHTML = "El campo es obligatorio.";
                errorFono.innerHTML = "El campo es obligatorio.";
               
                errorDirec.innerHTML = "El campo es obligatorio.";
                return false;
            }else {
                errorName.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorNumber.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorFono.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                
                
                errorDirec.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
            }
           

            return true;
        }