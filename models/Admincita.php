<?php

namespace Model;

class AdminCita extends ActiveRecord{

    protected static $tabla = 'citasServicios';
    protected static $columnasDB = ['id', 'hora', 'cliente', 'email', 'telefono', 'servicio', 'precio'];

    public mixed $id;
    public mixed $hora;
    public mixed $cliente;
    public mixed $email;
    public mixed $telefono;
    public mixed $servicio;
    public mixed $precio;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->hora = $args['hora'] ?? null;
        $this->cliente = $args['cliente'] ?? null;
        $this->email = $args['email'] ?? null;
        $this->telefono = $args['telefono'] ?? null;
        $this->servicio = $args['servicio'] ?? null;
        $this->precio = $args['precio'] ?? null;
    }

}
