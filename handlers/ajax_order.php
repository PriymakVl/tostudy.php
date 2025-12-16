<?php
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include/sessions.php';
	include_once '../include/config.inc.php';
	include_once '../include/db.php';
	include_once '../include/functions.php';
	header("Cache-Control: no-store"); //повна заборона кешування
	header("Content-Type: text/html; charset=utf-8");
	
	$username = mysqli_real_escape_string($link, trim($_POST['username']));
	$email = mysqli_real_escape_string($link, trim($_POST['email']));
	$tel = mysqli_real_escape_string($link, trim($_POST['tel']));
	$comment = mysqli_real_escape_string($link, trim($_POST['comment']));
	
	if (empty($username)) {
		$error['name'] = 'error';
		$error['error'] = 'Заполните имя';
		exit(json_encode($error));
	}
	
	if (empty($email)) {
		$error['name'] = 'error';
		$error['error'] = 'Заполните email';
		exit(json_encode($error));
	}
	
	// Проверяем e-mail на корректность
	if (!preg_match("/^[-0-9a-z_\.]+@[-0-9a-z_^\.]+\.[a-z]{2,3}$/i", $email)) {
		$error['name'] = 'error';
		$error['error'] = 'Неправильный email';
		exit(json_encode($error));
	}
	
	if (empty($tel)) {
		$error['name'] = 'error';
		$error['error'] = 'Заполните номер телефона';
		exit(json_encode($error));
	}
	
	$insert = "INSERT INTO 
	                       `tbl_orders`
					VALUES 
					       (NULL,
						   '$username',
						   '$email',
						   '$tel',
						   '$comment',
						   ". (int)$_POST['school'] .",
						   ". (int)$_POST['course'] .",
						   ". (int)$_POST['weeks'] .",
						   ". (int)$_POST['accommodation'] .",
						   NOW(),
						   1) ";
    $query = mysqli_query($link, $insert);
	$insert_id = mysqli_insert_id($link);
	mysqli_close($link);
	
	if ($query) {
		
		$mail = new Mail($config['email_from']); //создаем экземпляр класса
		$mail->setFromName($config['name']); //устанавливаем имя в обратном адресе
		
		//тело письма
		$body1 = '<h2>Новая заявка №'. $insert_id .'</h2>
		<table cellspacing="0" border="2px">
			<tr>
				<td style="padding: 10px 15px; font-size: 14px;">Имя:</td>
				<td style="padding: 10px 15px; font-size: 14px;">'. $username .'</td>
			</tr>
			<tr>
				<td style="padding: 10px 15px; font-size: 14px;">Номер телефона:</td>
				<td style="padding: 10px 15px; font-size: 14px;">'. $tel .'</td>
			</tr>
			<tr>
				<td style="padding: 10px 15px; font-size: 14px;">Email:</td>
				<td style="padding: 10px 15px; font-size: 14px;">'. $email .'</td>
			</tr>
		</table>';
		
		//шаблон письма
		$mess1 = templateMail($body1);
		//отправляем сообщение админу 
		$mail->send($config['email_admin'], 'Новая заявка №'. $insert_id, $mess1);
		
		$error['name'] = 'success';
		exit(json_encode($error));
	} else {
		$error['name'] = 'error';
		$error['error'] = 'Произошла ошибка';
		exit(json_encode($error));
	}
}