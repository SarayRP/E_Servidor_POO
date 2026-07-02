<?php

require_once __DIR__ . "/GESTION_USUARIOS/usuario.php";
require_once __DIR__ . "/GESTION_USUARIOS/repositorioUsuarios.php";
include __DIR__ . "/includes/menu.php"; //menu siempre visible 

// Crear repositorio
$repo = new RepositorioUsuarios("datos/usuarios.json");

// Obtener usuarios
$usuarios = $repo->obtenerUsuarios();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de usuarios</title>
    <link rel="stylesheet" href="CSS/estilos.css">
</head>
<body>

<main>
    <h1>Listado de usuarios</h1>

    <?php if (empty($usuarios)): ?>
        <p>No hay usuarios registrados</p>
    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Email</th>
                    <th>Telefono</th>
                    <th>DNI</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?php echo $u->getNombre(); ?></td>
                        <td><?php echo $u->getApellidos(); ?></td>
                        <td><?php echo $u->getEmail(); ?></td>
                        <td><?php echo $u->getTelefono(); ?></td>
                        <td><?php echo $u->getDni(); ?></td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

</main>

</body>
</html>

<?php include __DIR__ . "/includes/footer.php"; // footer siempre visible ?>
 