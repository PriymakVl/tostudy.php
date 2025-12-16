<?php
include_once './include/header.php';

/* Вывод языков
------------------------------------------------------- */
$languages = ''; //языки

$sql = "SELECT 
			   t1.`col_id`,
			   t1.`col_title_". $_SESSION['locale'] ."` AS `col_title`,
			   t1.`col_img`,
			   
			   (SELECT
			           COUNT(t4.`col_id`)
				  FROM 
				       `tbl_schools` t4
			 LEFT JOIN 
                       `tbl_cities` t3 ON t3.`col_id` = t4.`col_city_id` 
	         LEFT JOIN 
                       `tbl_countries` t2 ON t2.`col_id` = t3.`col_country_id`
				 WHERE 
				       t1.`col_id` = t2.`col_language_id` AND t4.`col_subcategory` = ". $_GET['sub_cat'] ."
			  GROUP BY 
	                   t1.`col_id`
			   ) AS `col_count_schools`
	           
		  FROM 
			   `tbl_languages` t1
	  ORDER BY 
			   t1.`col_id` ";
$query = mysqli_query($link, $sql);

if (mysqli_num_rows($query) > 0) {
	while ($row = mysqli_fetch_assoc($query)) {
		$row['col_count_schools'] = $row['col_count_schools'] ?? 0;
		$languages .= templateLanguage($row);
	}
}
?>



<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['pages']['schools']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->


<section class="section section-languages">
	<div class="wrap">
		<h1><?=$ini_file['pages']['schools']?></h1>
		<div class="languages"><?=$languages?></div>
	</div> <!-- /.wrap -->
</section> <!-- /.section-languages -->

	
<?php include_once './include/footer.php';