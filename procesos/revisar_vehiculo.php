<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION["id_usuario"]) || $_SESSION["id_rol"] != 2) {
    header("Location: ../vistas/login/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Acceso no permitido.");
}

$id_usuario_sesion = $_SESSION["id_usuario"];
$id_vehiculo = $_POST["id_vehiculo"];
$fecha_revision = $_POST["fecha_revision"];
$calificacion = $_POST["calificacion"];
$observacion = trim($_POST["observacion"]);

$sql = "SELECT id_personal FROM personal_administrativo WHERE id_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario_sesion);
$stmt->execute();
$id_personal = $stmt->get_result()->fetch_assoc()["id_personal"];

/*=========================
REGISTRAR REVISIÓN
(el trigger calcula "resultado" automáticamente)
=========================*/

$sql = "INSERT INTO revision_vehiculo (id_vehiculo, id_personal, fecha_revision, calificacion, observacion, resultado)
        VALUES (?, ?, ?, ?, ?, '')";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("iisis", $id_vehiculo, $id_personal, $fecha_revision, $calificacion, $observacion);
$stmt->execute();

/*=========================
ACTUALIZAR ESTADO DEL VEHÍCULO
=========================*/

$nuevo_estado = ($calificacion >= 65) ? "Apto" : "No Apto";

$sql = "UPDATE vehiculo SET estado_vehiculo = ? WHERE id_vehiculo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $nuevo_estado, $id_vehiculo);
$stmt->execute();

header("Location: ../vistas/personal/revisiones.php?ok=1");
exit();
?>