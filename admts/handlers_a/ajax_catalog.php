<?php
/* Школы
------------------------------------------------------- */
if ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include_a/config.inc.php';
	include_once '../include_a/db.php';
	include_once '../include_a/generate_chpu.php';
	header("Cache-Control: no-store"); //полный запрет кэширования
	header("Content-Type: text/html; charset=utf-8");
	
	if($_SESSION['profile'] != 'admin') {
		$error['name'] = 'error';
		$error['error'] = 'Авторизуйтесь';
		exit(json_encode($error));
	}
	
	
	if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
		$meta_title = mysqli_real_escape_string($link, trim($_POST['meta_title']));
		$meta_description = mysqli_real_escape_string($link, trim($_POST['meta_description']));
		$meta_keywords = mysqli_real_escape_string($link, trim($_POST['meta_keywords']));
		$title = mysqli_real_escape_string($link, trim($_POST['title']));
		
		$description_en = mysqli_real_escape_string($link, trim($_POST['description_en']));
		$description_es = mysqli_real_escape_string($link, trim($_POST['description_es']));
		$description_ua = mysqli_real_escape_string($link, trim($_POST['description_ua']));
		$description_ru = mysqli_real_escape_string($link, trim($_POST['description_ru']));
		$description_cn = mysqli_real_escape_string($link, trim($_POST['description_cn']));
		
		$img_mini = mysqli_real_escape_string($link, trim($_POST['img_mini']));
		$img = mysqli_real_escape_string($link, trim($_POST['img']));
		
		$array = array('<p><br></p>', '<h2><br></h2>', '<p></p>', '<h2></h2>', '<br></p>', '<br></h2>', 'style="width: 300px;"');
		
		$about_us_en = mysqli_real_escape_string($link, trim($_POST['about_us_en']));
		$about_us_en = str_replace($array, '', $about_us_en);
		
		$about_us_es = mysqli_real_escape_string($link, trim($_POST['about_us_es']));
		$about_us_es = str_replace($array, '', $about_us_es);
		
		$about_us_ua = mysqli_real_escape_string($link, trim($_POST['about_us_ua']));
		$about_us_ua = str_replace($array, '', $about_us_ua);
		
		$about_us_ru = mysqli_real_escape_string($link, trim($_POST['about_us_ru']));
		$about_us_ru = str_replace($array, '', $about_us_ru);
		
		$about_us_cn = mysqli_real_escape_string($link, trim($_POST['about_us_cn']));
		$about_us_cn = str_replace($array, '', $about_us_cn);
		
		$residence_en = mysqli_real_escape_string($link, trim($_POST['residence_en']));
		$residence_en = str_replace($array, '', $residence_en);
		
		$residence_es = mysqli_real_escape_string($link, trim($_POST['residence_es']));
		$residence_es = str_replace($array, '', $residence_es);
		
		$residence_ua = mysqli_real_escape_string($link, trim($_POST['residence_ua']));
		$residence_ua = str_replace($array, '', $residence_ua);
		
		$residence_ru = mysqli_real_escape_string($link, trim($_POST['residence_ru']));
		$residence_ru = str_replace($array, '', $residence_ru);
		
		$residence_cn = mysqli_real_escape_string($link, trim($_POST['residence_cn']));
		$residence_cn = str_replace($array, '', $residence_cn);
	}
	
	
	/* Новая школа
	------------------------------------------------------- */
	if ($_POST['action'] == 'add') {	
		
		$insert = "INSERT INTO
		                       `tbl_schools`
						VALUES 
						       (NULL,
							   ". (int)$_POST['city_id'] .",
							   '$meta_title',
							   '$meta_description',
							   '$meta_keywords',
							   '$title',
							   '',
							   '$img_mini',
							   '$img',
							   
							   '$description_en',
							   '$description_es',
							   '$description_ua',
							   '$description_ru',
							   '$description_cn',
							   
							   '$about_us_en',
							   '$about_us_es',
							   '$about_us_ua',
							   '$about_us_ru',
							   '$about_us_cn',
							   
							   '$residence_en',
							   '$residence_es',
							   '$residence_ua',
							   '$residence_ru',
							   '$residence_cn',
							   
							   ". (int)$_POST['registration_fee'] .",
							   ". (int)$_POST['home_page'] .",
							   ". (int)$_POST['currency'] .",
							   ". (int)$_POST['subcategory'] .") ";
		$query = mysqli_query($link, $insert);
		$id = mysqli_insert_id($link);
		
		$url = '/school/'. $id .'/'. generate_chpu($title);
		$update = "UPDATE `tbl_schools` SET `col_url` = '$url' WHERE `col_id` = ". (int)$id;
		$query2 = mysqli_query($link, $update);
		mysqli_close($link);

		if ($query2) {
			$error['name'] = 'success';
			$error['id'] = $id;
			exit(json_encode($error));
		} else {
			$error["name"] = "error";
			$error["error"] = 'Возникла ошибка';
			exit(json_encode($error));
		}
	} //END 'add'
	
	
	/* Редактирование школы
	------------------------------------------------------- */
	if ($_POST['action'] == 'edit') {
		
		$update = "UPDATE 
		                  `tbl_schools`
					  SET 
						  `col_city_id` = ". (int)$_POST['city_id'] .",
						  `col_meta_title` = '$meta_title',
						  `col_meta_description` = '$meta_description',
						  `col_meta_keywords` = '$meta_keywords',
						  `col_title` = '$title',
						  `col_img_mini` = '$img_mini',
						  `col_img` = '$img',
						 
						  `col_description_en` = '$description_en',
						  `col_description_es` = '$description_es',
						  `col_description_ua` = '$description_ua',
						  `col_description_ru` = '$description_ru',
						  `col_description_cn` = '$description_cn',
						  
						  `col_about_us_en` = '$about_us_en',
						  `col_about_us_es` = '$about_us_es',
						  `col_about_us_ua` = '$about_us_ua',
						  `col_about_us_ru` = '$about_us_ru',
						  `col_about_us_cn` = '$about_us_cn',
						  
						  `col_residence_en` = '$residence_en',
						  `col_residence_es` = '$residence_es',
						  `col_residence_ua` = '$residence_ua',
						  `col_residence_ru` = '$residence_ru',
						  `col_residence_cn` = '$residence_cn',
						  
						  `col_registration_fee` = ". (int)$_POST['registration_fee'] .",
						  `col_home_page` = ". (int)$_POST['home_page'] .",
						  `col_currency` = ". (int)$_POST['currency'] .",
						  `col_subcategory` = ". (int)$_POST['subcategory'] ."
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
	
	
	/* Удаление школы
	------------------------------------------------------- */
	if ($_POST['action'] == 'delete') {
		
		$delete = "DELETE FROM `tbl_schools` WHERE `col_id` = ". (int)$_POST['id'] ;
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