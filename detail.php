<?php
include_once './include/header.php';

/* Вывод курсов
------------------------------------------------------- */
$courses = ''; //курсы
$courses_op = ''; //список курсов для калькулятора
$weeks_op = ''; //список недель для калькулятора

$sql_c = "SELECT 
			     `col_id`,
				 `col_title_". $_SESSION['locale'] ."` AS `col_title`,
				 `col_description_". $_SESSION['locale'] ."` AS `col_description`,
				 `col_price`
		    FROM  
			     `tbl_courses`
		   WHERE 
			     `col_school_id` = ". (int)$_GET['id'];
$query_c = mysqli_query($link, $sql_c);

while($row_c = mysqli_fetch_assoc($query_c)) {
	$courses .= templateCourse($row_c);
	$courses_op .= templateCourseOption($row_c);
	$weeks_op .= courseCost($row_c);
}


/* Шаблон списка курсов
------------------------------------------------------- */
function templateCourseOption($arr) {
	return '<li class="js-course-option" data-value="'. $arr['col_id'] .'">'. $arr['col_title'] .'</li>';
}


/* Стоимость курса
------------------------------------------------------- */
function courseCost($arr) {
	$options = ''; //список недель для калькулятора
	$price = array_reverse(explode(',', $arr['col_price']));
	$i = 1;
	while ($value = current($price)) {
		$value .= ':'. $arr['col_id'];
		$options .= templateWeeksOption($value);
		$i ++;
		next($price);
	}
	
	return $options;
}


/* Шаблон недель
------------------------------------------------------- */
function templateWeeksOption($value) {
	$part = explode(':', $value);
	// добавил проверку таблице есть не правильно заполненные поля без третьего значения
	if (empty($part[2])) return '';
	return '<li class="js-weeks-option filtered" data-course="'. $part[2] .'" data-weeks="'. $part[0] .'" data-price="'. $part[1] .'">'. $part[0] .'</li>';
}


/* Жилье для калькулятора
------------------------------------------------------- */

//список жилья для калькулятора
$accommodation_op = '<li class="js-accommodation-option" data-price="0">'. $ini_file['calc']['without_accommodation'] .'</li>';

$sql_a = "SELECT 
			     `col_id`,
				 `col_title_". $_SESSION['locale'] ."` AS `col_title`,
				 `col_price`
		    FROM  
			     `tbl_accommodation`
		   WHERE 
			     `col_school_id` = ". (int)$_GET['id'];
$query_a = mysqli_query($link, $sql_a);

while($row_a = mysqli_fetch_assoc($query_a)) {
	$accommodation_op .= '<li class="js-accommodation-option" data-price="'. $row_a['col_price'] .'">'. $row_a['col_title'] .'</li>';
}
?>


<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<a href="/schools.php"><?=$ini_file['pages']['schools']?></a>
		<a href="/countries.php?id=<?=$row['col_language_id']?>"><?=$row['col_language_title']?></a>
		<a href="/cities.php?id=<?=$row['col_country_id']?>"><?=$row['col_country_title']?></a>
		<a href="/city.php?id=<?=$row['col_city_id']?>"><?=$row['col_city_title']?></a>
		<span><?=$row['col_title']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<section id="product">
	<div class="wrap">
		
		<img src="/img/schools/big/<?=$row['col_img']?>" alt="<?=$row['col_title']?>" class="photo">
		<div class="content row" id="js-row">
			
			<div class="column-left">
				<h1><?=$row['col_title']?></h1>
				
				<div class="switch">
					<a href="#" class="active js-switch-tab" data-tab="1"><?=$ini_file['school']['tab1']?></a>
					<a href="#" class="js-switch-tab" data-tab="2"><?=$ini_file['school']['tab2']?></a>
					<a href="#" class="js-switch-tab" data-tab="3"><?=$ini_file['school']['tab3']?></a>
				</div> <!-- /.switch -->


				<div class="switch-mob js-open-form-select" data-id="#js-form-tabs">
					<span id="js-selected"><?=$ini_file['school']['tab1']?></span>
					<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M4.34344 0.305084L0.30303 4.27119C-0.10101 4.67796 -0.10101 5.28813 0.30303 5.69491C0.70707 6.10169 1.31313 6.10169 1.71717 5.69491L5.05051 2.44068L8.28283 5.69492C8.68687 6.10169 9.29293 6.10169 9.69697 5.69492C9.89899 5.49153 10 5.28814 10 4.98305C10 4.77966 9.89899 4.47458 9.69697 4.27119L5.65657 0.305084C5.35354 -0.101695 4.64647 -0.101696 4.34344 0.305084Z" fill="#262626"></path>
					</svg>
					<ul id="js-form-tabs" class="form-select js-form-select">
						<li class="active js-switch-mob-tab" data-tab="1"><?=$ini_file['school']['tab1']?></li>
						<li class="js-switch-mob-tab" data-tab="2"><?=$ini_file['school']['tab2']?></li>
						<li class="js-switch-mob-tab" data-tab="3"><?=$ini_file['school']['tab3']?></li>
					</ul>
				</div> <!-- /.switch-mob -->
				
				<div class="wrap-tabs">
					<div class="tab tab1" id="js-tab1"><?=$row['col_about_us']?></div>	
					<div class="tab hidden tab2" id="js-tab2">
						<ul><?=$courses?></ul>
					</div>
					<div class="tab hidden tab1" id="js-tab3"><?=$row['col_residence']?></div>
			</div> <!-- /.wrap-tabs -->
				
				
			</div> <!-- /.column-left -->
			
			
			<div class="calc" id="js-calc">
				<h2><?=$ini_file['calc']['title']?></h2>
				<label class="input__label">
					<span><?=$ini_file['calc']['course_label']?></span>
					<span class="price" id="js-course-price"></span>
				</label>
				
				<div class="input__field input__select js-open-form-select"
					 data-value="0"
					 data-school="<?=$_GET['id']?>"
					 id="js-course" data-id="#js-form-course">
					<span class="js-selected"><?=$ini_file['calc']['course_placeholder']?></span>
					<?=$svg['arrow']?>
					<ul id="js-form-course" class="form-select js-form-select">
						<?=$courses_op?>
					</ul> <!-- /.form-select -->
				</div> <!-- /.input__field -->
				
				<label class="input__label">
					<span><?=$ini_file['calc']['weeks_label']?></span>
				</label>
				
				<div class="input__field input__select js-open-form-select" data-weeks="0" id="js-weeks" data-id="#js-form-weeks">
					<span class="js-selected"><?=$ini_file['calc']['weeks_placeholder']?></span>
					<?=$svg['arrow']?>
					<ul id="js-form-weeks" class="form-select js-form-select">
						<?=$weeks_op?>
					</ul> <!-- /.form-select -->
				</div> <!-- /.input__field -->
				
				<label class="input__label">
					<span><?=$ini_file['calc']['accommodation_label']?></span>
					<span class="price" id="js-accommodation-price"></span>
				</label>
				
				<div class="input__field input__select js-open-form-select" data-value="0" data-price="0" id="js-accommodation" data-id="#js-form-accommodation">
					<span class="js-selected"><?=$ini_file['calc']['accommodation_placeholder']?></span>
					<?=$svg['arrow']?>
					<ul id="js-form-accommodation" class="form-select js-form-select">
						<?=$accommodation_op?>
					</ul> <!-- /.form-select -->
				</div> <!-- /.input__field -->
				
				<div class="registration-fee row">
					<span><?=$ini_file['calc']['registration_fee']?>:</span>
					<span class="price" id="js-registration-fee" data-price="<?=$row['col_registration_fee']?>"><?=$row['col_registration_fee'] .' '. $arr_currency[$row['col_currency']]?></span>
				</div>
				
	<!-- 			<div class="discount row">
					<span><?//=$ini_file['calc']['discount']?>:</span>
					<span class="price" id="js-discount"></span>
				</div> -->
				
				<div class="to-pay">
					<span><?=$ini_file['calc']['to_pay']?>:</span>
					<span id="js-to-pay" data-currency="<?=$arr_currency[$row['col_currency']]?>"></span>
				</div>

				<div class="action">
					<a href="#" class="btn btn2 js-open-modal" data-modal-id="#js-modal-order"><?=$ini_file['calc']['btn']?></a>
				</div>

			</div> <!-- /.calc -->
		</div> <!-- /.content -->
	</div> <!-- /.wrap -->
</section> <!-- /#product -->

<?php
include_once './include/footer.php';