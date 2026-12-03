<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Enviar_emails {
    protected $ci;
    function __construct() {
        $this->notificaciones = 'cesar@nodo5.com'; #efectos de pruebas
        // $this->notificaciones = '';
        $this->evidencias = 'cesar@nodo5.com';
        $this->ci =& get_instance();

        $this->config = Array(
            'protocol' => 'sendmail',
            'mailpath' => '/usr/sbin/sendmail',
            'mailtype'  => 'html', 
            'charset'   => 'utf-8',
            'wordwrap'   => TRUE,
            'newline' => "\r\n"
        );
    }

    function enviar_email_contacto($mensaje, $asunto, $send_to = ''){
        #email que se envia al vendedor
        $this->ci->load->library('email');
        $this->ci->email->initialize($this->config);
        $this->ci->email->from('noreply@gyo.com', 'Ginecología & Obstetricia');

        if($send_to != '') {
            $this->ci->email->to($send_to); #notioficaciones
        } else {
            $this->ci->email->to($this->notificaciones); #notioficaciones
            $this->ci->email->bcc($this->evidencias);
        }

        $this->ci->email->subject($asunto);
        $this->ci->email->message($mensaje);
        // $this->email->send();
        if($this->ci->email->send(FALSE)) {
            $this->ci->email->clear();
            return true;
        } else {
            return false;
            //show_error($this->ci->email->print_debugger());
        }
    }
}

/* End of file Enviar_emails.php */
/* Location: ./application/libraries/Enviar_emails.php */
