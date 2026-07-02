<?php

require_once "usuario.php";

class RepositorioUsuarios {

    private $rutaArchivo;

    // constructor: define la ruta del archivo json
    public function __construct($rutaArchivo) {
        $this->rutaArchivo = $rutaArchivo;

        // si el archivo no existe, lo crea vacio
        if (!file_exists($this->rutaArchivo)) {
            file_put_contents($this->rutaArchivo, json_encode([]));
        }
    }

    // obtener todos los usuarios del json
    public function obtenerUsuarios() {
        $contenido = file_get_contents($this->rutaArchivo);
        $usuariosArray = json_decode($contenido, true);

        $usuarios = [];

        // convertir cada array en objeto Usuario
        foreach ($usuariosArray as $u) {
            $usuarios[] = new Usuario(
                $u["nombre"],
                $u["apellidos"],
                $u["email"],
                $u["telefono"],
                $u["dni"],
                $u["password"]
            );
        }

        return $usuarios;
    }

    // guardar un nuevo usuario
    public function guardarUsuario(Usuario $usuario) {

        // obtener usuarios actuales
        $usuarios = $this->obtenerUsuarios();

        // convertir a array
        $usuariosArray = [];

        foreach ($usuarios as $u) {
            $usuariosArray[] = $u->toArray();
        }

        // añadir nuevo usuario
        $usuariosArray[] = $usuario->toArray();

        // guardar en json
        file_put_contents($this->rutaArchivo, json_encode($usuariosArray, JSON_PRETTY_PRINT));
    }
    // evitar email duplicado
    public function existeEmail($email) {

    $usuarios = $this->obtenerUsuarios();

    foreach ($usuarios as $u) {
        if ($u->getEmail() === $email) {
            return true;
        }
    }

    return false;
}
}

?>