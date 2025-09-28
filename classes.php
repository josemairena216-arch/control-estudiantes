<?php
// Conexión a la BD
$conexion = new mysqli("localhost", "root", "", "ppp");
if ($conexion->connect_error) {
    die("❌ Error al conectar: " . $conexion->connect_error);
}

// -------------------- ELIMINAR --------------------
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM dto_students WHERE id = $id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// -------------------- DATOS PARA EDITAR --------------------
$editarData = null;
if (isset($_GET['editar'])) {
    $idEditar = intval($_GET['editar']);
    $editarRes = $conexion->query("SELECT * FROM dto_students WHERE id = $idEditar");
    if ($editarRes) $editarData = $editarRes->fetch_assoc();
}

// -------------------- VARIABLES PERSISTENTES --------------------
$nombre        = $_POST['nombre']        ?? $editarData['nombre']        ?? '';
$carnet        = $_POST['carnet']        ?? $editarData['carnet']        ?? '';
$anio          = $_POST['anio']          ?? $editarData['anio']          ?? '';
$ciclo         = $_POST['ciclo']         ?? $editarData['ciclo']         ?? '';
$materiaSel    = $_POST['materia']       ?? $editarData['materia']      ?? '';
$nota          = $_POST['nota']          ?? $editarData['nota']         ?? '';
$faltas        = $_POST['faltas']        ?? $editarData['faltas']       ?? '';
$tardanzas     = $_POST['tardanzas']     ?? $editarData['tardanzas']    ?? '';
$asistencia    = $_POST['asistencia']    ?? $editarData['asistencia']   ?? '';
$observaciones = $_POST['observaciones'] ?? $editarData['observaciones'] ?? '';

// -------------------- INSERTAR --------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agregar'])) {
    $nombreEsc = $conexion->real_escape_string($nombre);
    $carnetEsc = $conexion->real_escape_string($carnet);
    $materiaEsc = $conexion->real_escape_string($materiaSel);
    $obsEsc = $conexion->real_escape_string($observaciones);
    $conexion->query("INSERT INTO dto_students 
        (nombre,carnet,anio,ciclo,materia,nota,faltas,tardanzas,asistencia,observaciones)
        VALUES ('$nombreEsc','$carnetEsc',".(int)$anio.",".(int)$ciclo.",'$materiaEsc',
        ".($nota===''?'NULL':(float)$nota).",".(int)$faltas.",".(int)$tardanzas.",".(int)$asistencia.",'$obsEsc')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// -------------------- EDITAR --------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['editar'])) {
    $id = intval($_POST['id']);
    $nombreEsc = $conexion->real_escape_string($nombre);
    $carnetEsc = $conexion->real_escape_string($carnet);
    $materiaEsc = $conexion->real_escape_string($materiaSel);
    $obsEsc = $conexion->real_escape_string($observaciones);
    $conexion->query("UPDATE dto_students SET
        nombre='$nombreEsc', carnet='$carnetEsc', anio=".(int)$anio.", ciclo=".(int)$ciclo.",
        materia='$materiaEsc', nota=".($nota===''?'NULL':(float)$nota).",
        faltas=".(int)$faltas.", tardanzas=".(int)$tardanzas.", asistencia=".(int)$asistencia.",
        observaciones='$obsEsc' WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// -------------------- CARGAR MATERIAS --------------------
$materias = [];
if ($anio && $ciclo) {
    $sql = "SELECT * FROM materias WHERE anio = " . intval($anio) . " AND ciclo = " . intval($ciclo) . " ORDER BY nombre";
    $materias = $conexion->query($sql);
}

// -------------------- REGISTROS --------------------
$registros = $conexion->query("SELECT * FROM dto_students");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión Estudiantes</title>
<style>
    body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; background: #e9ecef; }
    .container { max-width: 1100px; margin: 40px auto; padding: 20px; background: #fff;
        border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #0D47A1; margin-bottom: 20px; }
    form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px 20px;
        background: #fdfdfd; padding: 20px; border: 1px solid #dee2e6; border-radius: 10px; }
    form label { font-weight: bold; margin-bottom: 5px; display: block; color: #333; }
    form input, form select, form textarea { width: 100%; padding: 8px 10px; border: 1px solid #ccc;
        border-radius: 6px; box-sizing: border-box; }
    form textarea { grid-column: span 2; resize: vertical; }
    form button { grid-column: span 2; padding: 12px; background: #0D47A1; color: #fff;
        border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
    form button:hover { background: #1565C0; }
    table { width: 100%; border-collapse: collapse; margin-top: 25px; font-size: 14px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; word-wrap: break-word; }
    th { background: #0D47A1; color: white; }
    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #f1f1f1; }
    a { text-decoration: none; font-weight: bold; margin: 0 5px; }
    a.editar { color: #28a745; }
    a.eliminar { color: #dc3545; }
</style>
</head>
<body>

<div class="container">
    <h2>📋 <?= $editarData ? "Editar Registro" : "Registrar Estudiante, Notas y Asistencia" ?></h2>
    <form method="post" action="">
        <?php if ($editarData): ?>
            <input type="hidden" name="id" value="<?= (int)$editarData['id'] ?>">
        <?php endif; ?>

        <div>
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
        </div>

        <div>
            <label>Carnet:</label>
            <input type="text" name="carnet" value="<?= htmlspecialchars($carnet) ?>" required>
        </div>

        <div>
            <label>Año:</label>
            <select name="anio" onchange="this.form.submit()" required>
                <option value="">-- Seleccionar --</option>
                <?php for($i=1; $i<=5; $i++): ?>
                    <option value="<?= $i ?>" <?= ($anio==$i)?'selected':'' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label>Semestre:</label>
            <select name="ciclo" onchange="this.form.submit()" required>
                <option value="">-- Seleccionar --</option>
                <?php if ($anio): 
                    $sqlSemestres = "SELECT DISTINCT ciclo FROM materias WHERE anio = " . intval($anio) . " ORDER BY ciclo";
                    $resultSemestres = $conexion->query($sqlSemestres);
                    $contador = 1;
                    while($rowSem = $resultSemestres->fetch_assoc()) {
                        $valorCiclo = $rowSem['ciclo'];
                        $isSelected = ((string)$ciclo === (string)$valorCiclo) ? 'selected' : '';
                        echo "<option value='{$valorCiclo}' {$isSelected}>Semestre {$contador}</option>";
                        $contador++;
                    }
                endif; ?>
            </select>
        </div>

        <div>
            <label>Materia:</label>
            <select name="materia" required>
                <option value="">-- Seleccionar --</option>
                <?php if ($anio && $ciclo && $materias && $materias->num_rows > 0): 
                    while($row = $materias->fetch_assoc()):
                        $sel = ($materiaSel === $row['nombre']) ? 'selected' : '';
                        echo "<option value='".htmlspecialchars($row['nombre'])."' $sel>".htmlspecialchars($row['nombre'])."</option>";
                    endwhile;
                endif; ?>
            </select>
        </div>

        <div>
            <label>Nota:</label>
            <input type="number" name="nota" step="0.01" value="<?= htmlspecialchars($nota) ?>">
        </div>

        <div>
            <label>Faltas:</label>
            <input type="number" name="faltas" min="0" value="<?= htmlspecialchars($faltas) ?>">
        </div>

        <div>
            <label>Tardanzas:</label>
            <input type="number" name="tardanzas" min="0" value="<?= htmlspecialchars($tardanzas) ?>">
        </div>

        <div>
            <label>Asistencia:</label>
            <input type="number" name="asistencia" min="0" value="<?= htmlspecialchars($asistencia) ?>">
        </div>

        <div style="grid-column: span 2;">
            <label>Observaciones:</label>
            <textarea name="observaciones"><?= htmlspecialchars($observaciones) ?></textarea>
        </div>

        <button type="submit" name="<?= $editarData ? 'editar' : 'agregar' ?>">
            <?= $editarData ? 'Actualizar' : 'Agregar' ?>
        </button>
    </form>

    <h2>📊 Registros</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Carnet</th>
            <th>Año</th>
            <th>Semestre</th>
            <th>Materia</th>
            <th>Nota</th>
            <th>Faltas</th>
            <th>Tardanzas</th>
            <th>Asistencia</th>
            <th>Observaciones</th>
            <th>Acciones</th>
        </tr>
        <?php while($r = $registros->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td><?= htmlspecialchars($r['carnet']) ?></td>
            <td><?= htmlspecialchars($r['anio']) ?></td>
            <td>Semestre <?= ((int)$r['ciclo'] % 2 == 1) ? 1 : 2 ?></td>
            <td><?= htmlspecialchars($r['materia']) ?></td>
            <td><?= htmlspecialchars($r['nota']) ?></td>
            <td><?= htmlspecialchars($r['faltas']) ?></td>
            <td><?= htmlspecialchars($r['tardanzas']) ?></td>
            <td><?= htmlspecialchars($r['asistencia']) ?></td>
            <td><?= htmlspecialchars($r['observaciones']) ?></td>
            <td>
                <a href="?editar=<?= (int)$r['id'] ?>" class="editar">✏️ Editar</a> | 
                <a href="?eliminar=<?= (int)$r['id'] ?>" class="eliminar" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>