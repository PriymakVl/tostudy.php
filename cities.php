<?php
include_once './include/header.php';

/* Вывод информации о языке
------------------------------------------------------- */
$sql0 = "SELECT 
                t1.`col_title_". $_SESSION['locale'] ."` AS `col_title`,				
				t2.`col_id` AS `col_language_id`,
				t2.`col_title_". $_SESSION['locale'] ."` AS `col_language_title`
		   FROM 
		   	    `tbl_countries` t1
	  LEFT JOIN
                `tbl_languages` t2 ON t2.`col_id` = t1.`col_language_id`
		  WHERE 
		        t1.`col_id` = ". (int)$_GET['id'] ."
	   GROUP BY
	            t1.`col_id` ";
$query0 = mysqli_query($link, $sql0);
$row0 = mysqli_fetch_assoc($query0);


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
		 WHERE
		       t3.`col_country_id` = ". (int)$_GET['id'] ."
	  GROUP BY
	           t4.`col_id` ";
$query = mysqli_query($link, $sql);

if (mysqli_num_rows($query) > 0) {
	while ($row = mysqli_fetch_assoc($query)) {
		$schools .= templateSchool($row);
	}
}


/* Вывод городов
------------------------------------------------------- */
$cities = ''; //города

$sql_c = "SELECT 
			     t1.`col_id`,
			     t1.`col_title_". $_SESSION['locale'] ."` AS `col_title`,
			     t1.`col_img`,
				 
				 (SELECT
			           COUNT(t4.`col_id`)
				  FROM 
				       `tbl_schools` t4
				 WHERE 
				       t1.`col_id` = t4.`col_city_id`
			   ) AS `col_count_schools`
			  
		    FROM 
			     `tbl_cities` t1
		   WHERE
		         t1.`col_country_id` = ". (int)$_GET['id'] ."
	    ORDER BY 
			     t1.`col_id` ";
$query_c = mysqli_query($link, $sql_c);
//exit(mysqli_error($link));
if (mysqli_num_rows($query_c) > 0) {
	while ($row_c = mysqli_fetch_assoc($query_c)) {
		$row_c['col_count_schools'] = $row_c['col_count_schools'] ?? 0;
		$cities .= templateCity($row_c);
	}
}
?>


<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<a href="/schools.php"><?=$ini_file['pages']['schools']?></a>
		<a href="/countries.php?id=<?=$row0['col_language_id']?>"><?=$row0['col_language_title']?></a>
		<span><?=$row0['col_title']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->


<section class="section section-countries">
	<div class="wrap">
		<h1><?=$ini_file['cities']['title']?></h1>
		<div class="countries"><?=$cities?></div>
	</div> <!-- /.wrap -->
</section> <!-- /.section-countries -->

	
<section class="section section-schools">
	<div class="wrap">
		<h2><?=$ini_file['schools']['title']?></h2>
		<div class="schools"><?=$schools?></div>
	</div> <!-- /.wrap -->
</section> <!-- /.section-schools -->

	
<?php include_once './include/footer.php';