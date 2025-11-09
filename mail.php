<?php
	require 'PHPMailer/Exception.php';
	require 'PHPMailer/PHPMailer.php';
	require 'PHPMailer/SMTP.php';
	
	switch($_POST["pagina_envio"]){
	  case 'contacto':
		$name = $_POST['nombreapellido'];
		$empresa = $_POST['empresa'];
		$phone = $_POST['phone'];
		$email = $_POST['email'];
		$mensaje = stripslashes( nl2br( $_POST['mensaje'] ) );

		$google_url = "https://www.google.com/recaptcha/api/siteverify";
		$str = $_POST['g-recaptcha-response'];
		$secret = '6Ldk7sQfAAAAAD601MO87AEGguqFk8yAGoFO3iAI';
		$ip = $_SERVER['REMOTE_ADDR'];
		$url = $google_url."?secret=".$secret."&response=".$str."&remoteip=".$ip;
 
		//INICIAMOS cURL
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($curl, CURLOPT_TIMEOUT, 10);
		curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2.16) Gecko/20110319 Firefox/3.6.16");
		$res = curl_exec($curl);
		curl_close($curl);
 
		$resp = json_decode($res, true);
 
		//CHEQUEAMOS EL RESULTADO
		if($resp['success']) {
			$atributos = json_decode($response, TRUE);

			$error = array();

			if(!$atributos['success']){
				$error[] = 'Verificar captcha';
			}

			$subject = "Formulario de contacto web Diegal";

			$headers ="From: Web Diegal - contáctenos <$email>\n";
			$headers.="MIME-Version: 1.0\n";
			$headers.="Content-type: text/html; charset=utf-8";

			ob_start();
			?>
			Hola, buenas noticias! <br /><br />
			<?php echo ucfirst( $name ); ?>  ha enviado este correo por la web de Diegal desde el formulario de contáctenos.
			<br /><br />

			Nombres y Apellidos: <?php echo ucfirst( $name ); ?><br />
			Empresa: <?php echo $empresa; ?><br />
			Teléfono de contacto: <?php echo $phone; ?><br />
			Correo electrónico: <?php echo $email; ?><br />
			Mensaje: <br /><br />
			<?php echo $mensaje; ?>
			<br />
			<br />
			============================================================
			<?php
			$body = ob_get_contents();
			ob_end_clean();

			$mail = new PHPMailer\PHPMailer\PHPMailer();

			$mail->IsSMTP(); 

			$mail->CharSet="UTF-8";
			$mail->Host = "mail.inmobiliariadiegal.com";
			$mail->Port = 465; 
			$mail->SMTPSecure = 'ssl';  
			$mail->SMTPAuth = true; 
			$mail->IsHTML(true);

			//Authentication
			$mail->Username = "envio@inmobiliariadiegal.com";
			$mail->Password = "5nSi;.M7oDCL";

			//Set Params
			$mail->SetFrom("envio@inmobiliariadiegal.com");

			$mail->AddAddress("ventas@inmobiliariadiegal.com");
			$mail->AddAddress("alberto@emcperu.com");

			$mail->Subject = $subject;
			$mail->Body = $body;

			if(!$mail->Send()) {
				echo '<div class="alert alert-danger" role="alert">Su mensaje no se pudo enviar</div>';
			}else{
				echo '<div class="alert alert-success"><h3>¡Gracias!</h3>Su mensaje se envió con éxito.</div>';
			}
		} else {
		   echo '<div class="alert alert-danger" role="alert">No se pudo validar el mecanismo de seguridad</div>';
		}
	

	break;

	case 'form_modal':

		$name = $_POST['name'];
		$phone = $_POST['phone'];
		$from = $_POST['email'];
		
		$subject = "Formulario inmobiliaria Diegal de solicitud de información";
		$headers ="From: Solicitar comunicación con un asesor <$from>\n";
		$headers.="MIME-Version: 1.0\n";
		$headers.="Content-type: text/html; charset=utf-8";

		ob_start();
		?>
			Hola, buenas noticias! <br /><br />
			<?php echo ucfirst( $name ); ?>  ha enviado este correo por la web de Diegal desde el formulario de solicitud de comunicación con un asesor.
			<br /><br />

			Nombre y apellido: <?php echo ucfirst( $name ); ?><br />
			Teléfono: <?php echo $phone; ?><br />
			Email: <?php echo $from; ?><br />
			<br />
			============================================================
		<?php
		$body = ob_get_contents();
		ob_end_clean();

		$mail = new PHPMailer\PHPMailer\PHPMailer();

		$mail->IsSMTP(); 

		$mail->CharSet="UTF-8";
		$mail->Host = "mail.inmobiliariadiegal.com";
		$mail->Port = 465; 
		$mail->SMTPSecure = 'ssl';  
		$mail->SMTPAuth = true; 
		$mail->IsHTML(true);

		//Authentication
		$mail->Username = "envio@inmobiliariadiegal.com";
		$mail->Password = "5nSi;.M7oDCL";

		//Set Params
		$mail->SetFrom("envio@inmobiliariadiegal.com");

		$mail->AddAddress("ventas@inmobiliariadiegal.com");
		$mail->AddAddress("alberto@emcperu.com");

		$mail->Subject = $subject;
		$mail->Body = $body;

		if(!$mail->Send()) {
			echo '<div class="alert alert-danger" role="alert">Su mensaje no se pudo enviar</div>';
		}else{
			echo '<div class="alert alert-success"><h3>¡Gracias!</h3>Su mensaje se envió con éxito.</div>';
		}

	break;
}
?>

