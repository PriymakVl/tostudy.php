<?php
/* Курсы
------------------------------------------------------- */
if ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include_a/config.inc.php';
	include_once '../include_a/db.php';
	header("Cache-Control: no-store"); //полный запрет кэширования
	header("Content-Type: text/html; charset=utf-8");
	
	if($_SESSION['profile'] != 'admin') {
		$error['name'] = 'error';
		$error['error'] = 'Авторизуйтесь';
		exit(json_encode($error));
	}
	
	if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
		$title_en = mysqli_real_escape_string($link, trim($_POST['title_en']));
		$title_es = mysqli_real_escape_string($link, trim($_POST['title_es']));
		$title_ua = mysqli_real_escape_string($link, trim($_POST['title_ua']));
		$title_ru = mysqli_real_escape_string($link, trim($_POST['title_ru']));
		$title_cn = mysqli_real_escape_string($link, trim($_POST['title_cn']));
		
		$description_en = mysqli_real_escape_string($link, trim($_POST['description_en']));
		$description_es = mysqli_real_escape_string($link, trim($_POST['description_es']));
		$description_ua = mysqli_real_escape_string($link, trim($_POST['description_ua']));
		$description_ru = mysqli_real_escape_string($link, trim($_POST['description_ru']));	
		$description_cn = mysqli_real_escape_string($link, trim($_POST['description_cn']));
		
		$price = mysqli_real_escape_string($link, $_POST['price']);
	}
	
	
	/* Новый курс
	------------------------------------------------------- */
	if ($_POST['action'] == 'add') {		
		
		$insert = "INSERT INTO
		                       `tbl_courses`
						VALUES 
						       (NULL,
							   ". (int)$_POST['school'] .",
							   
							   '$title_en',
							   '$title_es',
							   '$title_ua',
							   '$title_ru',
							   '$title_cn',
							   
							   '$description_en',
							   '$description_es',
							   '$description_ua',
							   '$description_ru',
							   '$description_cn',
							   
							   '$price') ";
		$query = mysqli_query($link, $insert);
		$id = mysqli_insert_id($link);
		mysqli_close($link);
		
		if ($query) {
			$error['name'] = 'success';
			$error['id'] = $id;
			exit(json_encode($error));
		} else {
			$error["name"] = "error";
			$error["error"] = 'Возникла ошибка';
			exit(json_encode($error));
		}
	} //END 'add'
	
	
	/* Редактирование курса
	------------------------------------------------------- */
	if ($_POST['action'] == 'edit') {
		
		$update = "UPDATE 
		                  `tbl_courses`
					  SET 
						  `col_school_id` = ". (int)$_POST['school'] .",
						  
						  `col_title_en` = '$title_en',
						  `col_title_es` = '$title_es',
						  `col_title_ua` = '$title_ua',
						  `col_title_ru` = '$title_ru',
						  `col_title_cn` = '$title_cn',
						  
						  `col_description_en` = '$description_en',
						  `col_description_es` = '$description_es',
						  `col_description_ua` = '$description_ua',
						  `col_description_ru` = '$description_ru',
						  `col_description_cn` = '$description_cn',
						  
						  `col_price` = '$price'
					WHERE 
					      `col_id` = ". (int)$_POST['id'];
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
	} //END 'edit'
	
	
	/* Удаление курса
	------------------------------------------------------- */
	if ($_POST['action'] == 'delete') {
		
		$delete = "DELETE FROM `tbl_courses` WHERE `col_id` = ". (int)$_POST['id'] ;
		$query = mysqli_query($link, $delete);
		mysqli_close($link);

		if ($query) {
			$error['name'] = 'success';
			exit(json_encode($error));
		} else {
			$error['name'] = 'error';
			$error['error'] = 'Возникла ошибка';
			exit(json_encode($error));
		}
	} //END 'delete'
}