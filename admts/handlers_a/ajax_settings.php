<?php
/* Настройки
------------------------------------------------------- */
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include_a/config.inc.php';
	include_once '../include_a/db.php';
	header("Cache-Control: no-store"); //полный запрет кэширования
	header("Content-Type: text/html; charset=utf-8");
	
	if($_SESSION['profile'] != 'admin') {
		$error['name'] = 'error';
		$error['error'] = 'Авторизуйтесь';
		exit(json_encode($error));
	}
	
	$meta_title = mysqli_real_escape_string($link, trim($_POST['meta_title']));
	$meta_description = mysqli_real_escape_string($link, trim($_POST['meta_description']));
	$meta_keywords = mysqli_real_escape_string($link, trim($_POST['meta_keywords']));
	
	$tel = mysqli_real_escape_string($link, trim($_POST['tel']));
	$email = mysqli_real_escape_string($link, trim($_POST['email']));
	$facebook = mysqli_real_escape_string($link, trim($_POST['facebook']));
	$instagram = mysqli_real_escape_string($link, trim($_POST['instagram']));
	$vk = mysqli_real_escape_string($link, trim($_POST['vk']));
	$ok = mysqli_real_escape_string($link, trim($_POST['ok']));
	$telegram = mysqli_real_escape_string($link, trim($_POST['telegram']));
	
	$address_en = mysqli_real_escape_string($link, trim($_POST['address_en']));
	$address_es = mysqli_real_escape_string($link, trim($_POST['address_es']));
	$address_ua = mysqli_real_escape_string($link, trim($_POST['address_ua']));
	$address_ru = mysqli_real_escape_string($link, trim($_POST['address_ru']));
	$address_cn = mysqli_real_escape_string($link, trim($_POST['address_cn']));
	
	$schedule_en = mysqli_real_escape_string($link, trim($_POST['schedule_en']));
	$schedule_es = mysqli_real_escape_string($link, trim($_POST['schedule_es']));
	$schedule_ua = mysqli_real_escape_string($link, trim($_POST['schedule_ua']));
	$schedule_ru = mysqli_real_escape_string($link, trim($_POST['schedule_ru']));
	$schedule_cn = mysqli_real_escape_string($link, trim($_POST['schedule_cn']));
	
	$update = "UPDATE 
					   `tbl_settings`
				  SET 
					  `col_meta_title` = '$meta_title',
					  `col_meta_description` = '$meta_description',
					  `col_meta_keywords` = '$meta_keywords',
					  `col_tel` = '$tel',
					  `col_email` = '$email',
					  `col_facebook` = '$facebook',
					  `col_instagram` = '$instagram',
					  `col_vk` = '$vk',
					  `col_ok` = '$ok',
					  `col_telegram` = '$telegram',
					  
					  `col_address_en` = '$address_en',
					  `col_address_es` = '$address_es',
					  `col_address_ua` = '$address_ua',
					  `col_address_ru` = '$address_ru',
					  `col_address_cn` = '$address_cn',
					  
					  `col_schedule_en` = '$schedule_en',
					  `col_schedule_es` = '$schedule_es',
					  `col_schedule_ua` = '$schedule_ua',
					  `col_schedule_ru` = '$schedule_ru',
					  `col_schedule_cn` = '$schedule_cn'";
	$query = mysqli_query($link, $update);
	mysqli_close($link);

	if ($query) {
		$error['name'] = 'success';
		exit(json_encode($error));
	} else {
		$error['name'] = 'error';
		$error['error'] = 'Возникла ошибка';
		exit(json_encode($error));
	}
}