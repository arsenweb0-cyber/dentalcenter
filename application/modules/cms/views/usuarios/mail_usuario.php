<h3 style="font-family:Tahoma,sans-serif;">Has sido invitado</h3>
<table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
	<tbody>
		<tr style="background-color:#fff">
			<td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">
				Hola, <br><br>
				Te han concedido acceso al panel de adminsitración del sitio de Healteeth<br>
				Tus datos son:<br>
				Correo: <?= $correo; ?><br>
				Contraseña: <?= $password; ?><br><br>
				Para acceder, da clic en el siguiente enlace.<br>
				Si el link no funciona, copia y pega la url en tu navegador.<br><br>
				<a href="<?= base_url('cms'); ?>"><?= base_url('cms'); ?></a><br><br>
				Si no has solictado este proceso, por favor, ignora y comunicate con el webmaster del sistema.<br><br>

				Saludos.
			</td>
		</tr>
	</tbody>
</table>
