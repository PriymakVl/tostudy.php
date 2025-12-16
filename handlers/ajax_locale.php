<?php
if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
	include_once '../include/sessions.php';
	header("Cache-Control: no-store"); //повна заборона кешування
	header("Content-Type: text/html; charset=utf-8");
	
	$_SESSION['locale'] = $_POST['locale'];
	exit('locale');
}