<?php

class Solicitud {

    private $conn;
    private $table = "solicitudes";

    public $id;
    public $trabajador;
    public $destino_id;
    public $vehiculo_id;
    public $fecha;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar solicitud
    public function registrar() {

        $query = "INSERT INTO solicitudes
                (trabajador, destino_id, vehiculo_id, fecha, estado)
                VALUES
                (:trabajador, :destino_id, :vehiculo_id, :fecha, :estado)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":trabajador", $this->trabajador);
        $stmt->bindParam(":destino_id", $this->destino_id);
        $stmt->bindParam(":vehiculo_id", $this->vehiculo_id);
        $stmt->bindParam(":fecha", $this->fecha);
        $stmt->bindParam(":estado", $this->estado);

        return $stmt->execute();
    }

    // Mostrar solicitudes
    public function listar() {

        $query = "SELECT 
                    solicitudes.id,
                    solicitudes.trabajador,
                    destinos.nombre AS destino,
                    vehiculos.placa AS vehiculo,
                    (SELECT COUNT(*) 
                    FROM solicitudes s2 
                    WHERE s2.vehiculo_id = vehiculos.id) AS capacidad,
                    solicitudes.fecha,
                    solicitudes.estado

                FROM solicitudes

                LEFT JOIN destinos
                ON solicitudes.destino_id = destinos.id

                LEFT JOIN vehiculos
                ON solicitudes.vehiculo_id = vehiculos.id

                ORDER BY solicitudes.id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    // Contar pasajeros
    public function contarPasajeros($vehiculo_id) {

        $query = "SELECT COUNT(*) as total
                  FROM solicitudes
                  WHERE vehiculo_id = :vehiculo_id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":vehiculo_id", $vehiculo_id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Buscar vehículo disponible
    public function obtenerVehiculoDisponible() {

        for($i = 1; $i <= 10; $i++) {

            $query = "SELECT COUNT(*) as total
                      FROM solicitudes
                      WHERE vehiculo_id = :vehiculo_id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":vehiculo_id", $i);

            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if($resultado['total'] < 4){

                return $i;
            }
        }

        return null;
    }
        // Eliminar solicitud
    public function eliminar($id){

        $query = "DELETE FROM solicitudes
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }
}

?>