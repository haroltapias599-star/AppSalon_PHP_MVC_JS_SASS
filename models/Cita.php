<?php
namespace Model;

class Cita extends ActiveRecord{
    
    //base de datos
    protected static $tabla = 'citas';
    protected static $columnasDB = ['id', 'fecha', 'hora', 'usuarioid'];

    public mixed $id;
    public mixed $fecha;
    public mixed $hora;
    public mixed $usuarioid;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->fecha = $args['fecha'] ?? '';
        $this->hora = $args['hora'] ?? '';
        $this->usuarioid = $args['usuarioId'] ?? $args['usuarioid'] ?? '';
    }
}