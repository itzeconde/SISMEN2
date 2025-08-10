<?php
include('conexion_be.php');

// Captura de filtros
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, $_GET['busqueda']) : '';
$especialidad = isset($_GET['especialidad']) ? mysqli_real_escape_string($conexion, $_GET['especialidad']) : '';
$doctor = isset($_GET['doctor']) ? mysqli_real_escape_string($conexion, $_GET['doctor']) : '';

// Consulta base
$sql = "SELECT c.id_cita, CONCAT(p.nombre, ' ', p.ap_pat, ' ', p.ap_mat) AS paciente,
               c.especialidad, c.doctor, c.fecha, c.hora
        FROM cita c
        INNER JOIN paciente p ON c.id_paciente = p.id_paciente
        WHERE 1=1";

// Aplicar filtros
if ($busqueda !== '') {
    $sql .= " AND CONCAT(p.nombre, ' ', p.ap_pat, ' ', p.ap_mat) LIKE '%$busqueda%'";
}
if ($especialidad !== '') {
    $sql .= " AND c.especialidad = '$especialidad'";
}
if ($doctor !== '') {
    $sql .= " AND c.doctor = '$doctor'";
}

$sql .= " ORDER BY c.fecha DESC, c.hora DESC";

$res = mysqli_query($conexion, $sql);

// Consultas para cargar opciones únicas
$especialidades = mysqli_query($conexion, "SELECT DISTINCT especialidad FROM cita ORDER BY especialidad ASC");
$doctores = mysqli_query($conexion, "SELECT DISTINCT doctor FROM cita ORDER BY doctor ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Listado de Citas</title>
  <link rel="stylesheet" href="consulcita.css" />
  <style>
    table img {
      width: 20px;
      cursor: pointer;
    }
    .buscador-container {
      display: flex;
      justify-content: flex-start;
      align-items: center;
      margin-bottom: 20px;
      gap: 15px;
      max-width: 1000px;
      margin-left: auto;
      margin-right: auto;
      flex-wrap: wrap;
    }
    .buscador-container form {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
    }
    .buscador-container input,
    .buscador-container select {
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    .buscador-container button {
      padding: 8px 12px;
      font-size: 14px;
      border-radius: 5px;
      border: none;
      background-color: #4CAF50;
      color: white;
      cursor: pointer;
    }
    .buscador-container button:hover {
      background-color: #45a049;
    }
    .link-regresar {
      font-size: 24px;
      color: #555;
      text-decoration: none;
      cursor: pointer;
      user-select: none;
      line-height: 1;
      padding: 5px 10px;
      border-radius: 3px;
      transition: color 0.3s;
    }
    .link-regresar:hover {
      color: #222;
    }
  </style>
</head>
<body>
  <header>
    <h1>Listado de Citas</h1>
  </header>

  <main>
    <div class="buscador-container">
      <form method="GET" action="">
        <input
          type="text"
          name="busqueda"
          placeholder="Buscar por nombre de paciente"
          value="<?= htmlspecialchars($busqueda) ?>"
        />

        <select name="especialidad">
          <option value="">Todas las especialidades</option>
          <?php while ($esp = mysqli_fetch_assoc($especialidades)): ?>
            <option value="<?= htmlspecialchars($esp['especialidad']) ?>" <?= $especialidad == $esp['especialidad'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($esp['especialidad']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <select name="doctor">
          <option value="">Todos los doctores</option>
          <?php while ($doc = mysqli_fetch_assoc($doctores)): ?>
            <option value="<?= htmlspecialchars($doc['doctor']) ?>" <?= $doctor == $doc['doctor'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($doc['doctor']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <button type="submit">Buscar</button>
        <button type="button" onclick="window.location.href='<?= basename(__FILE__) ?>'">Limpiar</button>
      </form>

      <a href="javascript:history.back()" class="link-regresar" title="Regresar">←</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Paciente</th>
          <th>Especialidad</th>
          <th>Doctor</th>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Editar</th>
          <th>Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($res && mysqli_num_rows($res) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
              <td><?= htmlspecialchars($row['id_cita']) ?></td>
              <td><?= htmlspecialchars($row['paciente']) ?></td>
              <td><?= htmlspecialchars($row['especialidad']) ?></td>
              <td><?= htmlspecialchars($row['doctor']) ?></td>
              <td><?= htmlspecialchars($row['fecha']) ?></td>
              <td><?= htmlspecialchars($row['hora']) ?></td>
              <td>
                <a href="editar_cita.php?id=<?= $row['id_cita'] ?>">
                  <img src="editar.jpeg" alt="Editar" title="Editar cita">
                </a>
              </td>
              <td>
                <a href="#" onclick="confirmarEliminacion(<?= $row['id_cita'] ?>)">
                  <img src="eliminar.jpeg" alt="Eliminar" title="Eliminar cita">
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8">No se encontraron citas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

  <script>
    function confirmarEliminacion(id) {
      if (confirm("¿Seguro que deseas eliminar esta cita?")) {
        window.location.href = "eliminar_cita.php?id=" + id;
      }
    }
  </script>
</body>
</html>
