<?php
/* Статьи на странице "новости"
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
		
		$array = array('<p><br></p>', '<h2><br></h2>', '<p></p>', '<h2></h2>', '<br></p>', '<br></h2>', 'style="width: 300px;"');
	
		$text_en = mysqli_real_escape_string($link, trim($_POST['text_en']));
		$text_en = str_replace($array, '', $text_en);

		$text_es = mysqli_real_escape_string($link, trim($_POST['text_es']));
		$text_es = str_replace($array, '', $text_es);

		$text_ua = mysqli_real_escape_string($link, trim($_POST['text_ua']));
		$text_ua = str_replace($array, '', $text_ua);

		$text_ru = mysqli_real_escape_string($link, trim($_POST['text_ru']));
		$text_ru = str_replace($array, '', $text_ru);

		$text_cn = mysqli_real_escape_string($link, trim($_POST['text_cn']));
		$text_cn = str_replace($array, '', $text_cn);
		
		$img = mysqli_real_escape_string($link, trim($_POST['img']));
		$img_big = mysqli_real_escape_string($link, trim($_POST['img_big']));
	}
	
	
	/* Новая статья
	------------------------------------------------------- */
	if ($_POST['action'] == 'add') {		
		
		$insert = "INSERT INTO 
		                       `tbl_articles`
						VALUES 
						       (NULL,
							   
							   '$title_en',
							   '$title_es',
							   '$title_ua',
							   '$title_ru',
							   '$title_cn',
							   
							   '$text_en',
							   '$text_es',
							   '$text_ua',
							   '$text_ru',
							   '$text_cn',
							   
							   '$img',
							   '$img_big',
							   3) ";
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
	
	
	/* Редактирование статьи
	------------------------------------------------------- */
	if ($_POST['action'] == 'edit') {
		
		$update = "UPDATE 
		                  `tbl_articles`
					  SET 
						  `col_title_en` = '$title_en',
						  `col_title_es` = '$title_es',
						  `col_title_ua` = '$title_ua',
						  `col_title_ru` = '$title_ru',
						  `col_title_cn` = '$title_cn',
						  
						  `col_text_en` = '$text_en',
						  `col_text_es` = '$text_es',
						  `col_text_ua` = '$text_ua',
						  `col_text_ru` = '$text_ru',
						  `col_text_cn` = '$text_cn',
						  
						  `col_img` = '$img',
						  `col_img_big` = '$img_big'  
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
	
	
	/* Удаление статьи
	------------------------------------------------------- */
	if ($_POST['action'] == 'delete') {
		
		$delete = "DELETE FROM `tbl_articles` WHERE `col_id` = ". (int)$_POST['id'] ;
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