<?php
/* Отзывы о сервисе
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
	
	
	/* Новый отзыв
	------------------------------------------------------- */
	if ($_POST['action'] == 'add') {
		
		$username = mysqli_real_escape_string($link, trim($_POST['username']));
		$comment = mysqli_real_escape_string($link, trim($_POST['comment']));
		
		$insert = "INSERT INTO `tbl_reviews` VALUES (NULL, '$username', '$comment', NOW(), 3, 0) ";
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
	
	
	/* Редактирование отзыва
	------------------------------------------------------- */
	if ($_POST['action'] == 'edit') {
		
		$username = mysqli_real_escape_string($link, trim($_POST['username']));
		$comment = mysqli_real_escape_string($link, trim($_POST['comment']));
		
		$update = "UPDATE 
		                  `tbl_reviews`
					  SET 
					      `col_username` = '$username',
						  `col_comment` = '$comment'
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
	
	
	/* Удаление отзыва
	------------------------------------------------------- */
	if ($_POST['action'] == 'delete') {
		
		$delete = "DELETE FROM `tbl_reviews` WHERE `col_id` = ". (int)$_POST['id'] ;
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