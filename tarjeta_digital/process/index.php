<?php
    if(isset($_POST)) {
        $verificar = $_POST['campo_verificar'];
        $form_name = $_POST['form_name'];

        if($verificar == '') {
            switch($form_name) {
                case 'liliana-lopez-maldonado':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'patricia-shirley-castro-prado':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'carolina-santos':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'lourdes-rodriguez':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'monserrath-rodriguez':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'monserrath-rodriguez':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'aylin-lopez':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'angel-brito':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'beery-sanchez':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'maricela-herrera':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'sandra-paola':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                case 'amanda-karina':
                    $Field1 = $_POST['Field1'];
                    $Field2 = $_POST['Field2'];
                    $Field3 = $_POST['Field3'];
                    $Field4 = $_POST['Field4'];
                    $Field5 = $_POST['Field5'];

                    $msg = '
                        <body>
                            <h2 style="line-height:135%;font-family:Tahoma,sans-serif;">Tarjeta Digital - Formulario de Contacto</h2>
                            <table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
                                <tbody>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Nombre:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field1.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Apellido:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field2.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Teléfono:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field3.'</td>
                                    </tr>
                                    <tr style="background-color:#fff">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">E-mail:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field4.'</td>
                                    </tr>
                                    <tr style="background-color:#f5f5f5">
                                        <th style="vertical-align:top;color:#222;text-align:left;padding:7px 9px 7px 9px;border-top:1px solid #eee">Mensaje:</th>
                                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">'.$Field5.'</td>
                                    </tr>
                                </tbody>
                            </table><br>
                    ';

                    require 'sends/PHPMailerAutoload.php';

                    //Create a new PHPMailer instance
                    $mail = new PHPMailer;
                    //Set who the message is to be sent from
                    $mail->setFrom($email, $nombre);
                    //Set who the message is to be sent to
                    $mail->addAddress('contacto@dentalcentercuernava.com');
                    // $mail->addAddress('cesar@nodo5.com');
                    //Set the subject line
                    $mail->Subject = 'Tarjeta digital - Healteeth';
                    //Read an HTML message body from an external file, convert referenced images to embedded,
                    //convert HTML into a basic plain-text alternative body
                    $mail->msgHTML($msg);
                    //Replace the plain text body with one created manually
                    $mail->AltBody = $msg;

                    //send the message, check for errors
                    if (!$mail->send()) {
                        echo "Mailer Error: " . $mail->ErrorInfo;
                        // return false;
                    } else {
                        header("Location: https://www.dentalcentercuernavaca.com/gracias");
                    }
                break;

                default:
                    header("Location: http://fakeupdate.net/win8/");
                // echo "1";
                break;
            }
        } else {
            header("Location: http://fakeupdate.net/win8/");
            // echo "2";
        }
    } else {
        header("Location: https://www.dentalcentercuernavaca.com/");
    }
