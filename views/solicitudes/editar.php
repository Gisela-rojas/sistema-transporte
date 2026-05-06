<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Solicitud</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">
<h3>Editar Solicitud</h3>
</div>

<div class="card-body">

<form method="POST"
action="index.php?action=actualizar">

<input type="hidden"
name="id"
value="<?= $dato['id'] ?>">

<label class="form-label">
Trabajador
</label>

<input type="text"
name="trabajador"
value="<?= $dato['trabajador'] ?>"
class="form-control mb-3">

<label class="form-label">
Estado
</label>

<select name="estado"
class="form-control mb-3">

<option value="Pendiente">
Pendiente
</option>

<option value="Aprobado">
Aprobado
</option>

</select>

<button type="submit"
class="btn btn-success">

Actualizar

</button>

<a href="index.php?action=listar"
class="btn btn-secondary">

Volver

</a>

</form>

</div>

</div>

</div>

</body>
</html>