<?php
include 'conexion_be.php';

$id = $_POST['id_paciente'];
$nombre = $_POST['nombre'];
$ap_pat = $_POST['ap_pat'];
$ap_mat = $_POST['ap_mat'];
$telefono = $_POST['telefono'];
$edad = $_POST['edad'];
$sexo = $_POST['sexo'];
$f_naci = $_POST['f_naci'];
$tip_san = $_POST['tip_san'];
$alergias = $_POST['alergias'];

$sql = "UPDATE pacientes SET 
    nombre = '$nombre',
    ap_pat = '$ap_pat',
    ap_mat = '$ap_mat',
    telefono = '$telefono',
    edad = '$edad',
    sexo = '$sexo',
    f_naci = '$f_naci',
    tip_san = '$tip_san',
    alergias = '$alergias'
    WHERE id_paciente = $id";

if (mysqli_query($conexion, $sql)) {
    echo "<script>alert('✅ Paciente actualizado'); window.location.href='consultar_pacientes.php';</script>";
} else {
    echo "<script>alert('❌ Error al actualizar'); window.location.href='consultar_pacientes.php';</script>";
}
