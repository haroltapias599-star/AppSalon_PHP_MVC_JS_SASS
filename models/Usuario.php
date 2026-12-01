<?php

namespace Model;

class Usuario extends ActiveRecord{

    //base de datos
    protected static $tabla = "usuarios";
    protected static $columnasDB = ["id", "nombre","apellido", "email", "password", "telefono", "admin", "confirmado", "token"];
    
    public mixed $id;
    public string $nombre;
    public string $apellido;
    public string $email;
    public string $password;
    public string $telefono;
    public int $admin;
    public int $confirmado;
    public ?string $token;

    public function __construct($args = []) {
        $this->id = $args["id"] ?? null;
        $this->nombre = $args["nombre"] ?? "";
        $this->apellido = $args["apellido"] ?? "";
        $this->email = $args["email"] ?? "";
        $this->password = $args["password"] ?? "";
        $this->telefono = $args["telefono"] ?? "";
        $this->admin = $args["admin"] ?? 0;
        $this->confirmado = $args["confirmado"] ?? 0;
        $this->token = $args["token"] ?? "";
    }

   // validaciones para registrar cuenta
    public function validarNuevaCuenta() {
        if(!$this->nombre) {
            self::$alertas["error"][] = "El nombre es obligatorio";
        }
        if(!$this->apellido) {
            self::$alertas["error"][] = "El apellido es obligatorio";
        }
        if(!$this->email) {
            self::$alertas["error"][] = "El email es obligatorio";
        }
        if(!$this->password) {
            self::$alertas["error"][] = "La contraseña es obligatoria";
        }
        if(strlen($this->password) < 6) {
            self::$alertas["error"][] = "La contraseña debe tener al menos 6 caracteres";
        }

        return self::$alertas;
    }

    //revisar que el usuario no este registrado
    public function existeUsuario() {
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '$this->email' LIMIT 1";

        $resultado = self::$db->query($query);

        if($resultado->num_rows){
            self::$alertas["error"][] = "El usuario ya esta registrado";  
        }

        return $resultado;
    }

    //validar email
    public function validarEmail() {
        if(!$this->email) {
            self::$alertas["error"][] = "El email es obligatorio";
        }
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            self::$alertas["error"][] = "El email no es valido";
        }
        return self::$alertas;
    }

    //validar password
    public function validarPassword() {
        if(!$this->password) {
            self::$alertas["error"][] = "La contraseña es obligatoria";
        }
        if(strlen($this->password) < 6) {
            self::$alertas["error"][] = "La contraseña debe tener al menos 6 caracteres";
        }
        return self::$alertas;
    }

    public function hashPassword() {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function crearToken() {
        $this->token = uniqid();
    }
    
    public function validarLogin() {
        if(!$this->email) {
            self::$alertas["error"][] = "El email es obligatorio";
        }
        if(!$this->password) {
            self::$alertas["error"][] = "La contraseña es obligatoria";
        }
        return self::$alertas;
    }

    public function comprobarPasswordandVerficado(mixed $password) {
        $resultado = password_verify($password, $this->password);

        if(!$resultado || !$this->confirmado) {
            self::$alertas["error"][] = "Password incorrecto o tu cuenta no ha sido confirmada";  
        } else{
            return true;
        }

        return false;
    }   


}