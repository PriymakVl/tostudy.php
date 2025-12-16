<?php
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include/sessions.php';
	include_once '../include/config.inc.php';
	include_once '../include/db.php';
	include_once '../include/functions.php';
	header("Cache-Control: no-store"); //полный запрет кэширования
	header("Content-Type: text/html; charset=utf-8");
	

	$sql = "SELECT 
				   `col_title_". $_SESSION['locale'] ."` AS `col_title`,
				   `col_text_". $_SESSION['locale'] ."` AS `col_text`,
				   `col_img_big`
			  FROM 
				   `tbl_articles`
		     WHERE 
	               `col_id` = ". (int) $_POST['id'];
	$query = mysqli_query($link, $sql);
	
	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
		
		$html = '<h2 class="title">'. $row['col_title'] .'</h2>
		<div class="article-head">
			<img src="img/articles/big/'. $row['col_img_big'] .'" alt="'. $row['col_title'] .'">
		</div>
		'. $row['col_text'];
	
		$error['name'] = 'success';
		$error['article'] = $html;
		exit(json_encode($error));
	} else {
		$error['name'] = 'error';
		$error['error'] = 'Произошла ошибка';
		exit(json_encode($error));
	}
}