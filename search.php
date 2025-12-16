<?php
include_once './include/header.php';

/* Условия поиска
------------------------------------------------------- */
$where = '';
$where .= ! empty($_GET['language']) ? 't2.`col_language_id` = '. (int)$_GET['language'] : '';
$where .= ! empty($_GET['country']) ? ' AND t3.`col_country_id` = '. (int)$_GET['country'] : '';
$where .= ! empty($_GET['city']) ? ' AND t4.`col_city_id` = '. (int)$_GET['city'] : '';
$where .= (! empty($where) && ! empty($_GET['school'])) ? ' AND ' : '';
$where .= ! empty($_GET['school']) ? "t4.`col_title` LIKE '%". mysqli_real_escape_string($link, trim($_GET['school'])) ."%'" : "";
$where = ! empty($where) ? 'WHERE '. $where : '';

//exit($where);

/* Вывод школ
------------------------------------------------------- */
$schools = ''; //школы

$sql = "SELECT 
			   t4.`col_title`,
			   t4.`col_url`,
			   t4.`col_img_mini`,
			   t4.`col_description_". $_SESSION['locale'] ."` AS `col_description`,
			   t4.`col_currency`,
			   t2.`col_title_". $_SESSION['locale'] ."` AS `col_country_title`,
			   t3.`col_title_". $_SESSION['locale'] ."` AS `col_city_title`,
			   t5.`col_price`
		  FROM  
			   `tbl_schools` t4
	 LEFT JOIN 
               `tbl_cities` t3 ON t3.`col_id` = t4.`col_city_id`
	 LEFT JOIN 
               `tbl_countries` t2 ON t2.`col_id` = t3.`col_country_id`
	 LEFT JOIN 
               `tbl_courses` t5 ON t5.`col_school_id` = t4.`col_id`
		       ". $where ."
	  GROUP BY
	           t4.`col_id` ";
$query = mysqli_query($link, $sql);

if (mysqli_num_rows($query) > 0) {
	while ($row = mysqli_fetch_assoc($query)) {
		$schools .= templateSchool($row);
	}
}

?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['pages']['search']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<section class="section search-page">
	<div class="wrap">
		<h1><?=$ini_file['search_page']['title']?></h1>
		
		<?php
		if (empty($schools)) {
			echo '<p class="empty">'. $ini_file['search_page']['empty'] .'</p>';
		} else {
		?>
		<div class="schools" id="js-products"><?=$schools?></div>
		<?php
		}
		?>
	</div> <!-- /.wrap -->
</section>

	
<?php include_once './include/footer.php';