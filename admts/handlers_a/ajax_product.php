<?php
/* Товар
------------------------------------------------------- */
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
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
		
		$code = mysqli_real_escape_string($link, trim($_POST['code']));
		$title = mysqli_real_escape_string($link, trim($_POST['title']));
		$bulb_socket = mysqli_real_escape_string($link, trim($_POST['bulb_socket']));
		$frame_material = mysqli_real_escape_string($link, trim($_POST['frame_material']));
		$frame_color = mysqli_real_escape_string($link, trim($_POST['frame_color']));
		
		$plafond_material = mysqli_real_escape_string($link, trim($_POST['plafond_material']));
		$plafond_color = mysqli_real_escape_string($link, trim($_POST['plafond_color']));
		$brand = mysqli_real_escape_string($link, trim($_POST['brand']));
		
		$img_mini = mysqli_real_escape_string($link, trim($_POST['img_mini']));
		$img1 = mysqli_real_escape_string($link, trim($_POST['img1']));
		$img2 = mysqli_real_escape_string($link, trim($_POST['img2']));
		$img3 = mysqli_real_escape_string($link, trim($_POST['img3']));
		$img4 = mysqli_real_escape_string($link, trim($_POST['img4']));
		$img5 = mysqli_real_escape_string($link, trim($_POST['img5']));
		$img6 = mysqli_real_escape_string($link, trim($_POST['img6']));
		$img7 = mysqli_real_escape_string($link, trim($_POST['img7']));
		$img8 = mysqli_real_escape_string($link, trim($_POST['img8']));
		
		$array = array('<p><br></p>', '<h2><br></h2>', '<p></p>', '<h2></h2>', '<br></p>', '<br></h2>', 'style="width: 300px;"');
		$description = str_replace($array, '', $_POST['description']);
		$description = mysqli_real_escape_string($link, trim($description));

		$country = mysqli_real_escape_string($link, trim($_POST['country']));
		$interior = mysqli_real_escape_string($link, trim($_POST['interior']));
	}
	
	/* Новый товар
	------------------------------------------------------- */
	if ($_POST['action'] == 'add') {
		
		$insert = "INSERT INTO 
		                       `tbl_schools`
						VALUES 
						       (NULL,
							   ". (int)$_POST['category_id'] .",
							   '$meta_title',
							   '$meta_description',
							   '$meta_keywords',
							   '$code',
							   '$title',
							   '',
							   
							   ". (int)$_POST['bulb_type'] .",
							   ". (int)$_POST['bulb_count'] .",
							   ". (int)$_POST['bulb_power'] .",
							   '$bulb_socket',
							   ". (int)$_POST['bulb_included'] .",
							   
							   ". (int)$_POST['voltage'] .",
							   ". (int)$_POST['area_lighting'] .",
							   '$frame_material',
							   '$frame_color',
							   '$plafond_material',
							   
							   '$plafond_color',
							   ". (int)$_POST['width'] .",
							   ". (int)$_POST['height'] .",
							   ". (int)$_POST['distance_wall'] .",
							   ". (int)$_POST['protection'] .",
							   
							   
							   '$brand',
							   ". (int)$_POST['price'] .",
							   ". (int)$_POST['price_old'] .",
							   '$img_mini',
							   '$img1',
							   '$img2',
							   '$img3',
							   '$img4',
							   
							   '$img5',
							   '$img6',
							   '$img7',
							   '$img8',
							   '$description',
							   
							   '$country',
							   '$interior',
							   ". (int)$_POST['style'] .",
							   ". (int)$_POST['label'] .",
							   ". (int)$_POST['popular'] .") ";
		$query = mysqli_query($link, $insert);
		$id = mysqli_insert_id($link);
		
		$url = '/detail/'. $id .'/'. generate_chpu($title);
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
	
	
	/* Редактирование товара
	------------------------------------------------------- */
	if ($_POST['action'] == 'edit') {
		
		$update = "UPDATE 
		                  `tbl_schools`
					  SET 
						  `col_category_id` = ". (int)$_POST['category_id'] .",
						  `col_meta_title` = '$meta_title',
						  `col_meta_description` = '$meta_description',
						  `col_meta_keywords` = '$meta_keywords',

						  `col_code` = '$code',
						  `col_title_ru` = '$title',
						  `col_bulb_type` = ". (int)$_POST['bulb_type'] .",
						  `col_bulb_count` = ". (int)$_POST['bulb_count'] .",
						  
						  `col_bulb_power` = ". (int)$_POST['bulb_power'] .",
						  `col_bulb_socket` = '$bulb_socket',
						  `col_bulb_included` = ". (int)$_POST['bulb_included'] .",
						  `col_voltage` = ". (int)$_POST['voltage'] .",
						  `col_area_lighting` = ". (int)$_POST['area_lighting'] .",
						  
						  `col_frame_material` = '$frame_material',
						  `col_frame_color` = '$frame_color',
						  `col_plafond_material` = '$plafond_material',
						  `col_plafond_color` = '$plafond_color',
						  `col_width` = ". (int)$_POST['width'] .",
						  
						  `col_height` = ". (int)$_POST['height'] .",
						  `col_distance_wall` = ". (int)$_POST['distance_wall'] .",
						  `col_protection` = ". (int)$_POST['protection'] .",
						  `col_brand` = '$brand',
						  `col_price` = ". (int)$_POST['price'] .",
						  
						  `col_price_old` = ". (int)$_POST['price_old'] .",
						  `col_img_mini` = '$img_mini',
						  `col_img1` = '$img1',
						  `col_img2` = '$img2',
						  `col_img3` = '$img3',
						  `col_img4` = '$img4',
						  
						  `col_img5` = '$img5',
						  `col_img6` = '$img6',
						  `col_img7` = '$img7',
						  `col_img8` = '$img8',
						  `col_description_ru` = '$description',
						  
						  `col_country` = '$country',
						  `col_interior` = '$interior',
						  `col_style` = ". (int)$_POST['style'] .",
						  `col_label` = ". (int)$_POST['label'] .",
						  `col_popular` = ". (int)$_POST['popular'] ."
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
	
	
	/* Удаление товара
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