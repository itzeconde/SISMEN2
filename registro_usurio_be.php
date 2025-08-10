<?php
    // Incluir el archivo de conexión a la base de datos
    include 'conexion_be.php';

    // Recibir datos enviados desde el formulario vía método POST
    $nombre = $_POST['nombre'];
    $ap_pat = $_POST['ap_pat'];
    $ap_mat = $_POST['ap_mat'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $correo = $_POST['correo'];
    $turno = $_POST['turno'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Verificar que no exista ya un usuario registrado con el mismo nombre de usuario
    $verificar_usuario = mysqli_query($conexion, "SELECT * FROM recepcionista WHERE usuario='$usuario'");

    if (mysqli_num_rows($verificar_usuario) > 0) {
        // Si el usuario ya existe
        echo '
            <script>
                alert("Este usuario ya está registrado, intenta con otro diferente.");
                window.location = "index.php";
            </script>
        ';
        exit(); 
    }

    // Insertar los datos recibidos 
    $query = "INSERT INTO recepcionista (nombre, ap_pat, ap_mat, edad, sexo, correo, turno, usuario, contrasena)
              VALUES ('$nombre', '$ap_pat', '$ap_mat', '$edad', '$sexo', '$correo', '$turno', '$usuario', '$contrasena')";

    $ejecutar = mysqli_query($conexion, $query); // Ejecutar la consulta

    if ($ejecutar) {
        // Si la inserción fue correcta
        echo '
            <script>
                alert("Te has registrado exitosamente. Ahora puedes iniciar sesión.");
                window.location = "index.php";
            </script>
        ';
    } else {
        // Si hubo error al insertar
        echo '
            <script>
                alert("Inténtalo de nuevo, no se ha logrado hacer tu registro.");
                window.location = "inicio.php";
            </script>
        ';
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($conexion);
?>
