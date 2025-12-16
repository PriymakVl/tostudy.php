<?php
/* Содержание брони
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
	
	
	function calc($row) {
		$weeks_temp = $row['col_weeks']; //количество недель чтобы получить цену курса
		$accommodation_all = 0; //цена жилья за все время
		$course_week = 0; //цена курса за неделю
		$course_all = 0; //цена курса за все время
		$discount_per = 8; //процент скидки за курс
		$discount = 0; //скидка за курс

			
		if ($weeks_temp > 5 && $weeks_temp < 10) {
			$weeks_temp = 5;
		} else if ($weeks_temp > 10) {
			$weeks_temp = 10;
		}
	
		$course_week = $row['col_price_week'. $weeks_temp];
		$course_all = $course_week * $row['col_weeks'];
		$discount = number_format($course_all * $discount_per / 100);
		$accommodation_all = $row['col_price'] * $row['col_weeks'];
		
		
		return $course_all - $discount + $row['col_registration_fee'] + $accommodation_all;
	}
	
	
	$sql = "SELECT 
				   t0.`col_weeks`,
				   t6.`col_title_ru` AS `col_accommodation_title`,
				   t6.`col_price`,
				   t5.`col_title_ru` AS `col_course_title`,
				   t5.`col_price`,
				   t1.`col_title_ru` AS `col_school_title`,
				   t1.`col_registration_fee`,
				   t2.`col_title_ru` AS `col_city_title`, 
				   t3.`col_title_ru` AS `col_country_title`,
				   t4.`col_title_ru` AS `col_language_title`
			  FROM  
				   `tbl_orders` t0
		 LEFT JOIN 
                   `tbl_accommodation` t6 ON t6.`col_id` = t0.`col_accommodation`
		 LEFT JOIN 
                   `tbl_courses` t5 ON t5.`col_id` = t0.`col_course_id`
		 LEFT JOIN 
                   `tbl_schools` t1 ON t1.`col_id` = t0.`col_school_id`
		 LEFT JOIN 
                   `tbl_cities` t2 ON t2.`col_id` = t1.`col_city_id`
		 LEFT JOIN
                   `tbl_countries` t3 ON t3.`col_id` = t2.`col_country_id`
	     LEFT JOIN
                   `tbl_languages` t4 ON t4.`col_id` = t3.`col_language_id`
			 WHERE 
				   t0.`col_id` = ". (int)$_POST['id'] ."
		  GROUP BY
		           t0.`col_id` ";
	$query = mysqli_query($link, $sql);
	
	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
	} else {
		$error['name'] = 'error';
		$error['error'] = 'Возникла ошибка';
		exit(json_encode($error));
	}
	
	$html = '
	<li>
		<span class="label">Язык:</span>
		<span>'. $row['col_language_title'] .'</span>
	</li>
	<li>
		<span class="label">Страна:</span>
		<span>'. $row['col_country_title'] .'</span>
	</li>
	<li>
		<span class="label">Город:</span>
		<span>'. $row['col_city_title'] .'</span>
	</li>
	<li>
		<span class="label">Школа:</span>
		<span>'. $row['col_school_title'] .'</span>
	</li>
	<li>
		<span class="label">Курс:</span>
		<span>'. $row['col_course_title'] .'</span>
	</li>
	<li>
		<span class="label">Количество недель:</span>
		<span>'. (! empty($row['col_weeks']) ? $row['col_weeks'] : '') .'</span>
	</li>
	<li>
		<span class="label">Тип проживания:</span>
		<span>'. $row['col_accommodation_title'] .'</span>
	</li>
	<li>
		<span class="label">Итого к оплате:</span>
		<span class="total">'. ((! empty($row['col_weeks']) && ! empty($row['col_course_id'])) ? calc($row) .' €' : '') .'</span>
	</li>';
	
	$error['name'] = 'success';
	$error['booking'] = $html;
	exit(json_encode($error));
}