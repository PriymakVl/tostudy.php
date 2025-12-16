<?php
include_once './include/sessions.php';
include_once './include/config.inc.php';
include_once './include/db.php';
include_once './include/functions.php';

$ini_file = parse_ini_file('./locale/'. $_SESSION['locale'] .'.ini', true); //Открываем соответствующий языковой файл

/* Вывод настроек
------------------------------------------------------- */
$sql_st = "SELECT 
			      `col_meta_title`,
				  `col_meta_description`,
				  `col_meta_keywords`,
				  `col_tel`,
				  `col_email`,
				  `col_facebook`,
				  `col_instagram`,
				  `col_vk`,
				  `col_ok`,
				  `col_telegram`,
				  `col_address_". $_SESSION['locale'] ."` AS `col_address`,
				  `col_schedule_". $_SESSION['locale'] ."` AS `col_schedule`
		     FROM 
		          `tbl_settings` ";
$query_st = mysqli_query($link, $sql_st);
$row_st = mysqli_fetch_assoc($query_st);

$meta_title = $row_st['col_meta_title'];
$meta_description = $row_st['col_meta_description'];
$meta_keywords = $row_st['col_meta_keywords'];


/* Страница школы
------------------------------------------------------- */
if (PAGE_URL == 'detail') {
	
	if (isset($_GET['route'])) { // параметр перенаправлення .htaccess
		$_GET['id'] = $_GET['route'];
	}

	$sql = "SELECT 
				   t1.`col_id`,
				   t1.`col_title`,
				   t1.`col_img`,
				   t1.`col_about_us_". $_SESSION['locale'] ."` AS `col_about_us`,
				   t1.`col_residence_". $_SESSION['locale'] ."` AS `col_residence`,
				   t1.`col_registration_fee`,
				   t1.`col_currency`,
				   t2.`col_id` AS `col_city_id`,
				   t2.`col_title_". $_SESSION['locale'] ."` AS `col_city_title`, 
				   t3.`col_id` AS `col_country_id`,
				   t3.`col_title_". $_SESSION['locale'] ."` AS `col_country_title`,
				   t4.`col_id` AS `col_language_id`,
				   t4.`col_title_". $_SESSION['locale'] ."` AS `col_language_title`
			  FROM  
				   `tbl_schools` t1
		 LEFT JOIN 
                   `tbl_cities` t2 ON t2.`col_id` = t1.`col_city_id`
		 LEFT JOIN
                   `tbl_countries` t3 ON t3.`col_id` = t2.`col_country_id`
	     LEFT JOIN
                   `tbl_languages` t4 ON t4.`col_id` = t3.`col_language_id`
			 WHERE 
				   t1.`col_id` = ". (int)$_GET['id'] ."
		  GROUP BY
		           t1.`col_id` ";

	$query = mysqli_query($link, $sql);
	$row = mysqli_fetch_assoc($query);

}

?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<title><?=$meta_title?></title>
	<meta name="description" content="">
	<meta name="keywords" content="">
	<link rel="stylesheet" href="/css/style.css" />
	<link rel="stylesheet" href="/css/media.css" />
</head>

<body id="page">
	<div class="wrapper">
		
		<?php
		if (PAGE_URL != 'index') {
		?>
		<header id="header">
			<div class="wrap topline row2">
				<div class="column-left row2">
					<a href="/" class="logo">to<span>study</span></a>
					<ul class="nav row2">
						<li class="link">
							<a href="/about.php"><?=$ini_file['nav']['link1']?></a>
						</li>
						<li class="link sel">
							<a href="#"><?=$ini_file['nav']['link2']?></a>
							<ul class="form-select">
								<li><a href="/schools.php?sub_cat=0"><?=$ini_file['nav']['link2_1']?></a></li>
								<li><a href="/schools.php?sub_cat=1"><?=$ini_file['nav']['link2_2']?></a></li>
								<li><a href="/schools.php?sub_cat=2"><?=$ini_file['nav']['link2_3']?></a></li>
							</ul> <!-- /.form-select -->
						</li> <!-- /.link -->
						<li class="link sel">
							<a href="/info.php"><?=$ini_file['nav']['link3']?></a>
							<ul class="form-select">
								<li><a href="/info.php"><?=$ini_file['nav']['link3']?></a></li>
								<li><a href="/news.php"><?=$ini_file['nav']['link8']?></a></li>
							</ul> <!-- /.form-select -->
						</li> <!-- /.link -->
						<li class="link">
							<a href="/insurance.php"><?=$ini_file['nav']['link4']?></a>
						</li>
						<li class="link">
							<a href="/how_to_order.php"><?=$ini_file['nav']['link5']?></a>
						</li>
						<li class="link">
							<a href="/reviews.php"><?=$ini_file['nav']['link6']?></a>
						</li>
						<li class="link">
							<a href="/contacts.php"><?=$ini_file['nav']['link7']?></a>
						</li>
					</ul> <!-- /.nav -->
				</div> <!-- /.column-left -->
				<div class="column-right row2">
					<a href="#" class="btn btn2 js-open-modal" data-modal-id="#js-modal-question"><?=$ini_file['header']['btn']?></a>
					<div class="language">
						<div class="selected js-open-form-select" id="js-language-site" data-id="#js-form-language-site">
							<span class="js-selected"><?=$_SESSION['locale']?></span>
							<img class="js-flag" src="/img/<?=$_SESSION['locale']?>.jpg" alt="">
						</div>
						<ul id="js-form-language-site" class="form-select js-form-select" data-redirect="<?=$_SERVER['REQUEST_URI']?>">
							<li class="js-language-site" data-locale="en">EN</li>
							<li class="js-language-site" data-locale="es">ES</li>
							<li class="js-language-site" data-locale="ua">UA</li>
							<li class="js-language-site" data-locale="ru">RU</li>
							<li class="js-language-site" data-locale="cn">CN</li>	
						</ul>
					</div> <!-- /.language -->
					<svg class="menu-toggle" id="js-menu-open" width="24" height="16" viewBox="0 0 24 16" fill="#1a1a1c" xmlns="http://www.w3.org/2000/svg">
						<path d="M0 2H24V0H0V2ZM-7.94729e-08 9L24 9V7L7.94729e-08 7L-7.94729e-08 9ZM-7.94729e-08 16L24 16V14L7.94729e-08 14L-7.94729e-08 16Z"></path>
					</svg>
				</div> <!-- /.column-right -->
			</div> <!-- /.topline -->
		</header>
		<?php
		}
		?>