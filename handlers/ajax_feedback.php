<?php
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include/config.inc.php';
	include_once '../include/db.php';
	include_once '../include/functions.php';
	header("Cache-Control: no-store"); //повна заборона кешування
	header("Content-Type: text/html; charset=utf-8");
	
	
	/* Обратная связь
	------------------------------------------------------- */
	if ($_POST['action'] == 'feedback') {
		
		$username = mysqli_real_escape_string($link, trim($_POST['username']));
		$email = mysqli_real_escape_string($link, trim($_POST['email']));
		$comment = mysqli_real_escape_string($link, trim($_POST['comment']));
		
		if (empty($username)) {
			$error['name'] = 'error';
			$error['error'] = 'Введите имя';
			exit(json_encode($error));
		}
		
		if (empty($email)) {
			$error['name'] = 'error';
			$error['error'] = 'Введите email';
			exit(json_encode($error));
		}
		
		// Проверяем e-mail на корректность
		if (!preg_match("/^[-0-9a-z_\.]+@[-0-9a-z_^\.]+\.[a-z]{2,3}$/i", $email)) {
			$error['name'] = 'error';
			$error['error'] = 'Неправильный email';
			exit(json_encode($error));
		}
		
		if (empty($comment)) {
			$error['name'] = 'error';
			$error['error'] = 'Напишите текст сообщения';
			exit(json_encode($error));
		}
		
		$insert = "INSERT INTO `tbl_feedback` VALUES (NULL, '$username', '$email', '$comment', NOW(), 1) ";
	} //END 'feedback'
	
	
	/* Форма для сбора контактных данных
	------------------------------------------------------- */
	if ($_POST['action'] == 'contacts') {
		
		$username = mysqli_real_escape_string($link, trim($_POST['username']));
		$email = mysqli_real_escape_string($link, trim($_POST['email']));
		
		if (empty($username)) {
			$error['name'] = 'error';
			$error['error'] = 'Введите имя';
			exit(json_encode($error));
		}
		
		if (empty($email)) {
			$error['name'] = 'error';
			$error['error'] = 'Введите email';
			exit(json_encode($error));
		}
		
		// Проверяем e-mail на корректность
		if (!preg_match("/^[-0-9a-z_\.]+@[-0-9a-z_^\.]+\.[a-z]{2,3}$/i", $email)) {
			$error['name'] = 'error';
			$error['error'] = 'Неправильный email';
			exit(json_encode($error));
		}
		
		$insert = "INSERT INTO `tbl_feedback` VALUES (NULL, '$username', '$email', '', NOW(), 1) ";
	} //END 'wholesale'
	
	
	$query = mysqli_query($link, $insert);
	mysqli_close($link);
	
	
	if ($query) {
		$error['name'] = 'success';
		exit(json_encode($error));
	} else {
		$error['name'] = 'error';
		$error['error'] = 'Произошла ошибка';
		exit(json_encode($error));
	}
}