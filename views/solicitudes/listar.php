<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Solicitudes Registradas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="public/css/estilos.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">
            Sistema de Transporte Institucional
        </span>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <h3>Solicitudes Registradas</h3>
        </div>

        <div class="card-body">

            <a href="index.php" class="btn btn-primary mb-3">
                ← Regresar al Formulario
            </a>

            <!-- ESTADO DE VEHÍCULOS -->
            <div class="mb-4">

                <h4>Estado de Vehículos</h4>

                <?php

                $vehiculos = [

                    "ABC-123" => 4,
                    "BCD-234" => 1,
                    "CDE-345" => 3,
                    "DEF-456" => 0,
                    "EFG-567" => 0,
                    "FGH-678" => 0,
                    "GHI-789" => 0,
                    "HIJ-890" => 0,
                    "IJK-901" => 0,
                    "JKL-012" => 0
                ];

                foreach($vehiculos as $placa => $cantidad){

                    // Vehículo lleno
                    if($cantidad >= 4){

                        echo "
                        <span class='badge bg-danger p-2 m-1'>
                            $placa - LLENO ($cantidad/4)
                        </span>";
                    }

                    // Vehículo disponible
                    else{

                        echo "
                        <span class='badge bg-success p-2 m-1'>
                            $placa - DISPONIBLE ($cantidad/4)
                        </span>";
                    }
                }

                ?>

            </div>

            <!-- TABLA -->
            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Trabajador</th>
                        <th>Destino</th>
                        <th>Vehículo</th>
                        <th>Capacidad</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while($fila = $datos->fetch(PDO::FETCH_ASSOC)) : ?>

                    <tr>

                        <td><?= $fila['id'] ?></td>

                        <td><?= $fila['trabajador'] ?></td>

                        <td><?= $fila['destino'] ?></td>

                        <td><?= $fila['vehiculo'] ?></td>

                        <td>

                        <?php

                        if($fila['capacidad'] >= 4){

                            echo "
                            <span class='badge bg-danger'>
                                {$fila['capacidad']}/4 - LLENO
                            </span>";

                        }else{

                            echo "
                            <span class='badge bg-success'>
                                {$fila['capacidad']}/4
                            </span>";
                        }

                        ?>

                        </td>

                        <td><?= $fila['fecha'] ?></td>

                        <td><?= $fila['estado'] ?></td>

                        <td>

                        <button class="btn btn-warning btn-sm" disabled>
                            Editar
                        </button>

                        <a href="index.php?action=eliminar&id=<?= $fila['id'] ?>"
                        onclick="return confirm('¿Eliminar solicitud?')"
                        class="btn btn-danger btn-sm">

                            Eliminar

                        </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

            <!-- PAGINACIÓN -->
            <nav>

                <ul class="pagination">

                    <li class="page-item">
                        <a class="page-link" href="#">
                            Anterior
                        </a>
                    </li>

                    <li class="page-item active">
                        <a class="page-link" href="#">
                            1
                        </a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">
                            Siguiente
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </div>

</div>

</body>
</html>