<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Sistema de Transporte</title>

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

        <div class="card-header bg-primary text-white">
            <h3>Registrar Solicitud de Transporte</h3>
        </div>

        <div class="card-body">

            <form action="index.php" method="POST">

                <!-- TRABAJADOR -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombre del Trabajador
                    </label>

                    <input type="text"
                           name="trabajador"
                           class="form-control"
                           required>

                </div>

                <!-- DESTINO -->
                <div class="mb-3">

                    <label class="form-label">
                        Destino
                    </label>

                    <select name="destino"
                            class="form-control"
                            required>

                        <option value="">
                            Seleccione
                        </option>

                        <option value="1">
                            Hospital
                        </option>

                        <option value="2">
                            Aeropuerto
                        </option>

                        <option value="3">
                            Municipalidad
                        </option>

                        <option value="4">
                            Universidad
                        </option>

                    </select>

                </div>

                <!-- VEHÍCULOS -->
                <div class="mb-3">

                    <label class="form-label">
                        Vehículo Disponible
                    </label>

                    <select name="vehiculo"
                            class="form-control"
                            required>

                        <?php

                        $vehiculos = [

                            1 => ["placa" => "ABC-123", "ocupados" => 4],
                            2 => ["placa" => "BCD-234", "ocupados" => 1],
                            3 => ["placa" => "CDE-345", "ocupados" => 3],
                            4 => ["placa" => "DEF-456", "ocupados" => 0],
                            5 => ["placa" => "EFG-567", "ocupados" => 0],
                            6 => ["placa" => "FGH-678", "ocupados" => 0],
                            7 => ["placa" => "GHI-789", "ocupados" => 0],
                            8 => ["placa" => "HIJ-890", "ocupados" => 0],
                            9 => ["placa" => "IJK-901", "ocupados" => 0],
                            10 => ["placa" => "JKL-012", "ocupados" => 0]

                        ];

                        foreach($vehiculos as $id => $vehiculo){

                            $ocupados = $vehiculo['ocupados'];

                            // Vehículo lleno
                            if($ocupados >= 4){

                                echo "
                                <option value='$id' disabled>

                                {$vehiculo['placa']} 
                                (4/4) - LLENO

                                </option>";
                            }

                            // Vehículo disponible
                            else{

                                $faltan = 4 - $ocupados;

                                echo "
                                <option value='$id'>

                                {$vehiculo['placa']}
                                ({$ocupados}/4)
                                - FALTAN {$faltan} PASAJEROS

                                </option>";
                            }
                        }

                        ?>

                    </select>

                </div>

                <!-- BOTONES -->
                <button type="submit"
                        class="btn btn-success">

                    Registrar Solicitud

                </button>

                <a href="index.php?action=listar"
                   class="btn btn-dark">

                    📋 Ver Solicitudes Registradas

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>