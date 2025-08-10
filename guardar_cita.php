<?php
$conexion = new mysqli("localhost", "root", "", "sismen.2");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Obtener datos del formulario
$paciente_id = $_POST['paciente_id'];
$especialidad = $_POST['especialidad'];
$doctor = $_POST['doctor'];
$sintomas = $_POST['sintomas'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];

// Validar que no esté ocupada la fecha y hora
$sql_check = "SELECT * FROM cita WHERE fecha = ? AND hora = ?";
$stmt = $conexion->prepare($sql_check);
$stmt->bind_param("ss", $fecha, $hora);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('La fecha y hora seleccionadas ya están ocupadas. Por favor, elige otra.');window.location.href='form_cita.php';</script>";
    exit;
}

// ✅ Ajusta aquí el nombre correcto de la columna en la tabla "cita"
$sql = "INSERT INTO cita (id_paciente, especialidad, doctor, sintomas, fecha, hora)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("isssss", $paciente_id, $especialidad, $doctor, $sintomas, $fecha, $hora);

if ($stmt->execute()) {
    echo "<script>alert('Cita agendada con éxito.');window.location.href='form_cita.php';</script>";
} else {
    echo "Error al guardar la cita: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
