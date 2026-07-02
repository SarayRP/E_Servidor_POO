<?php

class Validador {

    // nombre: solo letras y espacios, min 3 caracteres
    public static function validarNombre($nombre) {
        return preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,}$/", $nombre);
    }

    // email: formato valido
    public static function validarEmail($email) {
        return preg_match("/^[\w\.-]+@[\w\.-]+\.[a-zA-Z]{2,}$/", $email);
    }

    // telf: exactamente 9 digitos con uso de {9}
    public static function validarTelefono($telefono) {
        return preg_match("/^[0-9]{9}$/", $telefono);
    }

    // DNI: 8 num + 1 letra uso de {8} y [letra]
    public static function validarDNI($dni) {
        return preg_match("/^[0-9]{8}[a-zA-Z]$/", $dni);
    }

    // password: min 8 caracteres {8,}, 1 mayus[A-Z], 1 minus [a-z] y 1 num [0-9]
    public static function validarPassword($password) {
        return preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $password);
    }
    // comprobar dni con numero y letra, calcula letra correcta con la introducida
    public static function validarDNIletra($dni) { 
        $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
        $numero = substr($dni, 0, 8);
        $letra = strtoupper(substr($dni, 8, 1));

        if (!preg_match("/^[0-9]{8}[A-Za-z]$/", $dni)) {
        return false;
    }

    $indice = $numero % 23;

    return $letras[$indice] === $letra;
    }
}

?>