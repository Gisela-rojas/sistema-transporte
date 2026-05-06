<?php

require_once "controllers/SolicitudController.php";

$controller = new SolicitudController();

// ============================
// ACCIONES GET
// ============================

if(isset($_GET['action'])){

    // Mostrar solicitudes
    if($_GET['action'] == 'listar'){

        $controller->listar();
    }

    // Eliminar solicitud
    else if($_GET['action'] == 'eliminar'){

        $controller->eliminar();
    }

    // Mostrar formulario editar
    else if($_GET['action'] == 'editar'){

        $controller->editar();
    }

    // Actualizar solicitud
    else if($_GET['action'] == 'actualizar'){

        $controller->actualizar();
    }
}

// ============================
// GUARDAR NUEVA SOLICITUD
// ============================

else if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $controller->guardar();
}

// ============================
// MOSTRAR FORMULARIO PRINCIPAL
// ============================

else{

    require_once "views/solicitudes/crear.php";
}

?>