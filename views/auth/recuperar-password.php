<h1 class="nombre-pagina">Recuperar Password</h1>
<p class="descripcion-pagina">Ingresa tu nuevo password acontiuacion</p>

<?php
include __DIR__ . "/../templates/alertas.php";
/** @var bool $error */
?>


<?php if($error) return; ?>
<form action="" method="POST" class="formulario">
    <div class="campo">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Tu Nuevo Password">
    </div>
   <input type="submit" class="boton" value="Guardar Nuevo Password">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/crear">¿No tienes una cuenta? Crea una</a>  
</div>