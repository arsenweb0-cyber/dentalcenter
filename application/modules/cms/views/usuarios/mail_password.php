<h3 style="font-family:Tahoma,sans-serif;">Cambio de datos como usuario</h3>
<table cellspacing="0" cellpadding="0" style="width:100%;border-bottom:1px solid #eee;font-size:12px;line-height:135%;font-family:Tahoma,sans-serif">
	<tbody>
		<tr style="background-color:#fff">
			<td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">
				Hola, <br><br>
				Tu contraseña ha sido actualizada por un administrador<br>
				Tu nueva contraseña: <?= $password; ?><br><br>
				Accede al panel administrativo con esta nueva contraseña.<br>
				Te sugerimos cambiar esta contraseña por una nueva.<br><br>
				<a href="<?= base_url('cms'); ?>">Acceder al panel.</a><br><br>
				Si no has solictado este proceso, por favor, ignora y comunicate con el webmaster del sistema.<br><br>

				Saludos.
			</td>
		</tr>
	</tbody>
</table>