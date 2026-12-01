<?php

namespace Model;

class CitaServicio extends ActiveRecord {
    protected static $tabla = 'citasservicios';
    protected static $columnasDB = ['id', 'citaid', 'servicioid'];
    
    public mixed $id;
    public mixed $citaid;
    public mixed $servicioid;
    
    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->citaid = $args['citaId'] ?? $args['citaid'] ?? '';
        $this->servicioid = $args['servicioId'] ?? $args['servicioid'] ?? '';
    }

    
}    