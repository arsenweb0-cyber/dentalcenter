<?php
    if(isset($_GET)) {
        $vcard = $_GET['vcard'];
        
        switch($vcard) {
            case 'liliana-lopez-maldonado':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/liliana-lopez-maldonado/fotoperfil_1.jpg');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);

                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8:Liliana López Maldonado'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista Especialista en Endodoncia, Prótesis e Implantes.'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7772168338'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'patricia-shirley-castro-prado':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/patricia-shirley-castro-prado/fotoperfil.jpg');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8:Patricia Shirley Castro Prado'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista, Especialista en Ortodoncia.'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7772568559'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'carolina-santos':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/carolina-santos/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8:Carolina Santos'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista.'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7772168338'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'lourdes-rodriguez':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/lourdes-rodriguez/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8:Lourdes Rodríguez San Juan'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista, Especialista en Periodoncia.'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7772168338'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'monserrath-rodriguez':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/monserrath-rodriguez/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: Monserrath Rodríguez Leines'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'aylin-lopez':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/aylin-lopez/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D. Aylin López Galán'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'angel-brito':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/angel-brito/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D.M.F Dr. ANGEL BRITO FLORES'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujía Oral y Maxilofacial'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'beery-sanchez':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/beery-sanchez/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D.E.O Beery Sanchez Medina'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'maricela-herrera':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/maricela-herrera/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D.E.M Maricela Herrera Pineda'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'sandra-paola':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/sandra-paola/foto-perfil.png');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D.E.O. SANDRA PAOLA CARREON'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;

            case 'amanda-karina':
                #get extension of logo PNG
                $imagen = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/tarjeta_digital/img/perfiles/amanda-karina/foto-perfil.jpg');
                $imagen_b64 = base64_encode($imagen);
                $arreglo = explode(' ', $vcard);
    
                header('Cache-Control: public');
                header('Content-Description: File Transfer');
                header('Content-disposition: attachment; filename=vCard'.$arreglo[0].$arreglo[1].'.vcf');
                header('Content-Type: text/vcard;charset=utf-8;');
                $str = 'BEGIN:VCARD'."\n";
                $str.='VERSION:2.1'."\n";
                $str.='PHOTO;ENCODING=BASE64;TYPE=JPEG:'.$imagen_b64."\n\n";
                $str.= 'N;CHARSET=utf-8:'.$arreglo[1].';'.$arreglo[0]."\n";
                $str.= 'FN;CHARSET=utf-8: C.D AMANDA KARINA MORENO SALINAS'."\n";
                $str.= 'ORG;CHARSET=utf-8:Cirujano Dentista'."\n";
                // $str.= 'TEL;WORK;VOIC'."\n";
                $str.= 'TEL;CELL;VOICE:7771888576'."\n";
                // $str.= 'URL:'.$tarjeta->row('facebook')."\n";
                // $str.= 'URL:'.$tarjeta->row('twitter')."\n";
                // $str.= 'URL:'.$tarjeta->row('instagram')."\n";
                // $str.= 'URL:'.$tarjeta->row('youtube')."\n";
                $str.= 'URL:https://www.dentalcentercuernavaca.com/'."\n";
                $str.= 'URL;WORK:'.$vcard."\n";
                $str.= 'EMAIL;INTERNET:contacto@dentalcentercuernavaca.com'."\n";
                $str.= 'END:VCARD'."\n";
                echo $str;
                break;
            
            default:
                ?>
                    <script type='text/javascript'>
                        window.close();
                    </script>
                <?php
                break;
        }
    } else {
        ?>
            <script type='text/javascript'>
                window.close();
            </script>
        <?php
    }