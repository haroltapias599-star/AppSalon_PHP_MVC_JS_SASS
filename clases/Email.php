<?php


namespace Clases;
use PHPMailer\PHPMailer\PHPMailer;

class Email {
    public mixed $email;
    public mixed $nombre;
    public mixed $token;
    
    public function __construct($nombre, $email, $token) {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->token = $token;
    }

    public function enviarConfirmacion() {
        //crear el objeto de mail

        $mail = new PHPMailer();
        $mail->isSMTP();

        $mail->Host = 'smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = '6b73412a2e9511';
        $mail->Password = 'c40a90324ef2d9';
        $mail->Port = 2525;

        $mail->setFrom('correo@appsalon.com');
        $mail->addAddress('correo@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Confirmar Cuenta';

        //contenido html
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $contenidoHTML = "<h1>Confirmar Cuenta</h1>";
        $contenidoHTML .= "<p>Hola " . $this->nombre . ",</p>";
        $contenidoHTML .= "<p>Has creado una cuenta en AppSalon, confirma tu cuenta haciendo clic en el siguiente enlace:</p>";
        $contenidoHTML .= "<a href='http://localhost:3000/confirmar-cuenta?token=" . $this->token . "'>Confirmar Cuenta</a>";
        $contenidoHTML .= "<p>Si no has creado esta cuenta, puedes ignorar este mensaje.</p>";
        $contenidoHTML .= "<p>Atentamente, El equipo de AppSalon</p>";

        $mail->Body = $contenidoHTML;

        //enviar el correo
        $mail->send();
    }

    public function enviarInstrucciones() {
        //crear el objeto de mail

        $mail = new PHPMailer();
        $mail->isSMTP();

        $mail->Host = 'smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = '6b73412a2e9511';
        $mail->Password = 'c40a90324ef2d9';
        $mail->Port = 2525;

        $mail->setFrom('correo@appsalon.com');
        $mail->addAddress('correo@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Restablecer Contraseña';

        //contenido html
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $contenidoHTML = "<h1>Confirma tu cuenta</h1>";
        $contenidoHTML .= "<p>Hola " . $this->nombre . ",</p>";
        $contenidoHTML .= "<p>Has solicitado restablecer tu contraseña, confirma tu cuenta haciendo clic en el siguiente enlace:</p>";
        $contenidoHTML .= "<a href='http://localhost:3000/recuperar?token=" . $this->token . "'>Reestablecer Contraseña</a>";
        $contenidoHTML .= "<p>Si no has creado esta cuenta, puedes ignorar este mensaje.</p>";
        $contenidoHTML .= "<p>Atentamente, El equipo de AppSalon</p>";

        $mail->Body = $contenidoHTML;

        //enviar el correo
        $mail->send();
    }
}