function validarFormulario() {
           // var nombre = document.getElementById("nombre").value;
            var correo = document.getElementById("correo").value;
            var clave = document.getElementById("clave").value;
            var errorEmail = document.getElementById("error-email");
            var errorPassword = document.getElementById("error-password");

            // Verificar si los campos están vacíos
            if (correo === "") {
                errorEmail.innerHTML = "El campo correo es obligatorio.";
                return false;
            } else {
                errorEmail.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
            }

            if (clave === "") {
                errorPassword.innerHTML = "El campo clave es obligatorio.";
                return false;
            } else {
                errorPassword.innerHTML = ""; // Limpiar el mensaje si el campo está lleno
            }

            return true;
        }