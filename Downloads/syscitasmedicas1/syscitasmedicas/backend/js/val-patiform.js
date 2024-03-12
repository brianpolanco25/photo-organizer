function validarFormulario() {
           // var nombre = document.getElementById("nombre").value;
            var nompati = document.getElementById("nompati").value;
            var numpati = document.getElementById("numpati").value;
            var telepati = document.getElementById("telepati").value;
            var corrpati = document.getElementById("corrpati").value;
            var nacipati = document.getElementById("nacipati").value;
            var direcpati = document.getElementById("direcpati").value;
            // var numpati = document.getElementById("numpati").value;
            

            var errorName = document.getElementById("error-name");
            var errorNumber = document.getElementById("error-number");
            var errorFono = document.getElementById("error-fono");
            var errorMail = document.getElementById("error-email");
            var errorNaci = document.getElementById("error-naci");
            var errorDirec = document.getElementById("error-direc");
           // var errorPassword = document.getElementById("error-number");

            if (nompati === "" || numpati === "" || telepati === "" || corrpati === "" || nacipati === "" 
                || direcpati === "") {

                errorName.innerHTML = "El campo es obligatorio.";
                errorNumber.innerHTML = "El campo es obligatorio.";
                errorFono.innerHTML = "El campo es obligatorio.";
                errorMail.innerHTML = "El campo es obligatorio.";
                errorNaci.innerHTML = "El campo es obligatorio.";
                errorDirec.innerHTML = "El campo es obligatorio.";
                return false;
            }else {
                errorName.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorNumber.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorFono.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorMail.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorNaci.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
                errorDirec.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
            }
           

            return true;
        }