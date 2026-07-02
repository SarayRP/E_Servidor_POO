<?php

require_once __DIR__ . "/GESTION_USUARIOS/usuario.php";
require_once __DIR__ . "/GESTION_USUARIOS/validador.php";
require_once __DIR__ . "/GESTION_USUARIOS/repositorioUsuarios.php";
include __DIR__ . "/includes/menu.php"; //menu siempre visible 

$errores = [];
$exito = "";

// inicializar variables
$nombre = "";
$apellidos = "";
$email = "";
$telefono = "";
$dni = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recoger datos
    $nombre = $_POST["nombre"] ?? "";
    $apellidos = $_POST["apellidos"] ?? "";
    $email = $_POST["email"] ?? "";
    $telefono = $_POST["telefono"] ?? "";
    $dni = $_POST["dni"] ?? "";
    $password = $_POST["password"] ?? "";
    $repo = new RepositorioUsuarios("datos/usuarios.json");

    
    // Validaciones
    if (!Validador::validarNombre($nombre)) {
        $errores["nombre"] = "Nombre invalido";
    }

    if (!Validador::validarNombre($apellidos)) {
        $errores["apellidos"] = "Apellidos invalidos";
    }

    if (!Validador::validarEmail($email)) {
        $errores["email"] = "Email invalido";
    }

    if (!Validador::validarTelefono($telefono)) {
        $errores["telefono"] = "Telefono invalido (9 digitos)";
    }

    if (!Validador::validarDNI($dni)) {
        $errores["dni"] = "DNI invalido (8 numeros y una letra)";
    }

    if (!Validador::validarPassword($password)) {
        $errores["password"] = "Password invalida (min 8 caracteres, mayuscula, minuscula y numero)";
    }
    //mensaje de eror si el email esta duplicado
    if ($repo->existeEmail($email)) {
    $errores["email"] = "El email ya esta registrado";
    }

    

    // Si no hay errores
    if (empty($errores)) {

        // Crear objeto usuario
        $usuario = new Usuario($nombre, $apellidos, $email, $telefono, $dni, $password);

        // Guardar usuario
        $repo = new RepositorioUsuarios("datos/usuarios.json");
        $repo->guardarUsuario($usuario);

        $exito = "Usuario registrado correctamente";

        // Limpiar formulario
        $nombre = $apellidos = $email = $telefono = $dni = $password = "";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta usuario</title>
    <link rel="stylesheet" href="CSS/estilos.css">
</head>
<body>

<main>
    <h1>Alta de usuario</h1>

    <?php if ($exito): ?>
        <p><?php echo $exito; ?></p>
    <?php endif; ?>

    <form method="POST">

        <section>
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo $nombre; ?>" class="<?php echo isset($errores['nombre']) ? 'error' : ''; ?>">
            <small><?php echo $errores['nombre'] ?? ""; ?></small>
        </section>

        <section>
            <label>Apellidos</label>
            <input type="text" name="apellidos" value="<?php echo $apellidos; ?>" class="<?php echo isset($errores['apellidos']) ? 'error' : ''; ?>">
            <small><?php echo $errores['apellidos'] ?? ""; ?></small>
        </section>

        <section>
            <label>Email</label>
            <input type="text" name="email" value="<?php echo $email; ?>" class="<?php echo isset($errores['email']) ? 'error' : ''; ?>">
            <small><?php echo $errores['email'] ?? ""; ?></small>
        </section>

        <section>
            <label>Telefono</label>
            <input type="text" name="telefono" value="<?php echo $telefono; ?>" class="<?php echo isset($errores['telefono']) ? 'error' : ''; ?>">
            <small><?php echo $errores['telefono'] ?? ""; ?></small>
        </section>

        <section>
            <label>DNI</label>
            <input type="text" name="dni" value="<?php echo $dni; ?>" class="<?php echo isset($errores['dni']) ? 'error' : ''; ?>">
            <small><?php echo $errores['dni'] ?? ""; ?></small>
        </section>

        <section>
            <label>Password</label>
            <input type="password" name="password" value="<?php echo $password; ?>" class="<?php echo isset($errores['password']) ? 'error' : ''; ?>">
            <small><?php echo $errores['password'] ?? ""; ?></small>
        </section>

        <button type="submit">Registrar</button>

    </form>
</main>

</body>
</html>

<?php include __DIR__ . "/includes/footer.php"; // footer siempre visible  ?>
