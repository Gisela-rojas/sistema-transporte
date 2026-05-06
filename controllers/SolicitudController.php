<?php

require_once "config/database.php";
require_once "models/Solicitud.php";

class SolicitudController {

    private $db;
    private $solicitud;

    public function __construct() {

        $database = new Database();
        $this->db = $database->conectar();

        $this->solicitud = new Solicitud($this->db);
    }

    // Registrar solicitud
    public function guardar() {

        // Validar POST
        if($_POST){

            /*
            // VALIDAR HORARIO
            $horaActual = date("H:i");

            if($horaActual < "08:00" || $horaActual > "16:00"){

                echo "
                <div style='padding:20px;
                background:orange;
                color:black;
                font-size:25px;
                text-align:center;'>

                SOLICITUD PROGRAMADA PARA EL DÍA SIGUIENTE

                </div>";

                return;
            }
            */

            // Vehículo seleccionado
            $vehiculoSeleccionado = $_POST['vehiculo'];

            // Validar capacidad
            $pasajeros = $this->solicitud->contarPasajeros($vehiculoSeleccionado);

            // Vehículo lleno
            if($pasajeros['total'] >= 4){

                echo "
                <div style='padding:20px;
                background:red;
                color:white;
                font-size:25px;
                text-align:center;'>

                VEHÍCULO LLENO

                </div>";

                return;
            }

            // Asignar datos
            $this->solicitud->trabajador = $_POST['trabajador'];

            $this->solicitud->destino_id = $_POST['destino'];

            $this->solicitud->vehiculo_id = $vehiculoSeleccionado;

            $this->solicitud->fecha = date("Y-m-d H:i:s");

            $this->solicitud->estado = "Pendiente";

            // Guardar
            if($this->solicitud->registrar()){

                header("Location: index.php?action=listar");
                exit();

            }else{

                echo "ERROR AL GUARDAR";
            }
        }
    }

    // Mostrar solicitudes
    public function listar() {

        $datos = $this->solicitud->listar();

        require_once "views/solicitudes/listar.php";
    }

    // Eliminar solicitud
    public function eliminar(){

        if(isset($_GET['id'])){

            $id = $_GET['id'];

            $this->solicitud->eliminar($id);

            header("Location: index.php?action=listar");
        }
    }
}

?>