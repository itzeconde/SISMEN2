<?php
include 'conexion_be.php';

$id = $_GET['id'];
$sql = "SELECT * FROM paciente WHERE id_paciente = $id";
$resultado = mysqli_query($conexion, $sql);
$paciente = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Paciente</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
    }

    h2 {
      color: #333;
    }

    form {
      max-width: 600px;
      background-color: #f9f9f9;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 4px;
      border: 1px solid #aaa;
    }

    input[type="submit"] {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #4CAF50;
      border: none;
      color: white;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #45a049;
    }

    .volver {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      color: #fff;
      background-color: #2196F3;
      padding: 8px 15px;
      border-radius: 4px;
    }

    .volver:hover {
      background-color: #0b7dda;
    }
  </style>
</head>
<body>

  <h2>Editar Paciente</h2>

  <form action="actualizar_paciente.php" method="POST">
    <input type="hidden" name="id_paciente" value="<?= $paciente['id_paciente'] ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $paciente['nombre'] ?>" required>

    <label>Apellido Paterno:</label>
    <input type="text" name="ap_pat" value="<?= $paciente['ap_pat'] ?>" required>

    <label>Apellido Materno:</label>
    <input type="text" name="ap_mat" value="<?= $paciente['ap_mat'] ?>" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= $paciente['telefono'] ?>" required>

    <label>Edad:</label>
    <input type="number" name="edad" value="<?= $paciente['edad'] ?>" required>

    <label>Sexo:</label>
    <input type="text" name="sexo" value="<?= $paciente['sexo'] ?>" required>

    <label>Fecha de Nacimiento:</label>
    <input type="date" name="f_naci" value="<?= $paciente['f_naci'] ?>" required>

    <label>Tipo de Sangre:</label>
    <input type="text" name="tip_san" value="<?= $paciente['tip_san'] ?>" required>

    <label>Alergias:</label>
    <input type="text" name="alergias" value="<?= $paciente['alergias'] ?>">

    <input type="submit" value="Actualizar">
  </form>

  <a class="volver" href="consultar_pacientes.php">← Volver</a>

</body>
</html>
