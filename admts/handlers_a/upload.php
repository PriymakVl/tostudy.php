<?php
if (!empty($_FILES)) {
	$tempFile = $_FILES['files']['tmp_name'];
	$ext = mb_strtolower(strrchr($_FILES['files']['name'], ".")); //расширение файла
	$allowed = array('.jpg', '.jpeg', '.gif', '.png');
	
	if (!in_array($ext, $allowed)) {
		$error['code'] = '2';
		exit(json_encode($error));
	}

	$mimetype = array('image/jpeg', 'image/gif', 'image/png');
	$imageinfo = getimagesize($tempFile);

	if (!in_array($imageinfo['mime'], $mimetype)) {
		$error['code'] = '2';
		exit(json_encode($error));
	}
	
	$file = $_POST;
	$file['name'] = time().'_'.rand(0,1000).$ext; //уникальное имя файла
	
	//перемещаем загруженный файл в папку "file"
	if(move_uploaded_file($_FILES['files']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] .'/img/'. $file['folder'] .'/'. $file['name'])){
		$error['code'] = '1';
		$error['file'] = $file;
		exit(json_encode($error));
	} else {
		$error['code'] = '3';
		exit(json_encode($error));
	}
}