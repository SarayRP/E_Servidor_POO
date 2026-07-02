<?php

class Usuario {

    // atributos privados
    private $nombre;
    private $apellidos;
    private $email;
    private $telefono;
    private $dni;
    private $password;

    // constructor
    public function __construct($nombre, $apellidos, $email, $telefono, $dni, $password) {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->dni = $dni;
        $this->password = $password;
    }

    // getters
    public function getNombre() {
        return $this->nombre;
    }

    public function getApellidos() {
        return $this->apellidos;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function getDni() {
        return $this->dni;
    }

    public function getPassword() {
        return $this->password;
    }

    // setters
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function setDni($dni) {
        $this->dni = $dni;
    }

    public function setPassword($password) {
        $this->password = $password;
    }

    // metodo para convertir el objeto a array
    public function toArray() {
        return [
            "nombre" => $this->nombre,
            "apellidos" => $this->apellidos,
            "email" => $this->email,
            "telefono" => $this->telefono,
            "dni" => $this->dni,
            "password" => $this->password
        ];
    }
}

?>