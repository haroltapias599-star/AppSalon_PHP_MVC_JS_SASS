<?php

namespace Controllers;
use Model\Usuario;
use MVC\Router;
use Clases\Email;

//anotacion que indica que la variable $usuario es un objeto de la clase Usuario o null
/** @var Usuario|null $usuario */



class LoginController {
    public static function login(Router $router) {

        $alertas = [];
        $auth = new Usuario();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new Usuario($_POST);
            $alertas = $auth->validarLogin();


            if(empty($alertas)) {
                //buscar el usuario
                /** @var Usuario|null $usuario */
                $usuario = Usuario::where('email', $auth->email);

                //verificar que el usuario exista y sea correcto
                if($usuario) {
                    //verificar password
                    if($usuario->comprobarPasswordandVerficado($auth->password)){
                        //auntenticar el usuario
                        if(!isset($_SESSION)) {
                            session_start();
                        }
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre. " ". $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        //redireccionar
                        if($usuario->admin === 1) {
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header('Location: /admin');
                        } else {
                            header('Location: /cita');
                        }
                    }
                } else{
                    Usuario::setAlerta('error', 'Usuario no encontrado');
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/login', [
            'alertas' => $alertas,
            'auth' => $auth
        ]);
    }

    public static function logout() {
        session_start();
        $_SESSION = [];
        header('Location: /');
    }

    public static function olvide(Router $router) {

        $alertas = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail();

            if(empty($alertas)){
                /** @var Usuario|null $usuario */
                $usuario = Usuario::where('email', $auth->email);

                if($usuario && $usuario->confirmado === 1) {
                    //crear token
                    $usuario->crearToken();
                    $usuario->guardar();

                    //enviar email
                    $email = new Email($usuario->nombre, $usuario->email, $usuario->token);
                    $email->enviarInstrucciones();

                    //alerta de exito
                    Usuario::setAlerta('exito', 'Revisa tu correo electronico');
                } else{
                    Usuario::setAlerta('error', 'El usuario no existe o no esta confirmado');
                }
            }

            $alertas = Usuario::getAlertas();

        }


        $router->render('auth/olvidar-password', [
            'alertas' => $alertas,
        ]);
    }

    public static function recuperar(Router $router) {
        $alertas = [];
        $error = false;
        
        $token = s($_GET['token']);

        //buscar usuario por token
        /** @var Usuario|null $usuario */
        $usuario = Usuario::where('token', $token);

        if(empty($usuario)) {
            Usuario::setAlerta('error', 'Token no valido');
            $error = true;
        }


        if($_SERVER['REQUEST_METHOD'] === 'POST' && !$error){
            //LEER EL NUEVO PASSWORD Y GUARDARLO

            $password = new Usuario($_POST);
            $alertas = $password->validarPassword();

            if(empty($alertas)) {
                //actualizar el usuario
                $usuario->password = $password->password;
                $usuario->hashPassword();
                $usuario->token = '';
                
                $resultado = $usuario->guardar();

                if($resultado) {
                    header('Location: /');
                    exit;
                }
            }
        }


        //mostrar alertas
        $alertas = Usuario::getAlertas();
        $router->render('auth/recuperar-password', [
            'alertas' => $alertas,
            'error' => $error,
        ]);




        
    }

    public static function crear(Router $router) {

        $usuario = new Usuario();

        //alertas vacias
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarNuevaCuenta();

            //revisar que las alertas esten vacias
            if(empty($alertas)) {
                //verficar que el usuario no este registrado
                $resultado = $usuario->existeUsuario();

                if($resultado->num_rows) {
                    $alertas = Usuario::getAlertas();
                }else{
                    //hashear password
                    $usuario->hashPassword();

                    //generar un token
                    $usuario->crearToken();

                    //enviar el correo
                    $email = new Email($usuario->nombre, $usuario->email, $usuario->token);
                    $email->enviarConfirmacion();

                    //crear el usuario
                    $resultado = $usuario->guardar();

                    if($resultado) {
                        header('Location: /mensaje');
                    }
                    
                }
                
            }
            
        }
        

        $router->render('auth/crear-cuenta', [
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }


    public static function mensaje(Router $router) {
        $router->render('auth/mensaje');
    }

    public static function confirmar(Router $router) {

        $alertas = [];
        $token = s($_GET['token']);

        /** @var Usuario|null $usuario */
        $usuario = Usuario::where('token', $token);

        if(empty($usuario)){
            //mostrar mensaje de error
            Usuario::setAlerta('error', 'Token no valido');
        } else{
            //modificar al usuario confirmado 
            $usuario->confirmado = 1;
            $usuario->token = '';
            $usuario->guardar();
            Usuario::setAlerta('exito', 'Cuenta confirmada correctamente');
        }
        
        $alertas = Usuario::getAlertas();
        
        $router->render('auth/confirmar-cuenta',[
            'alertas' => $alertas
        ]);
    }
}