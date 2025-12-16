<?php
include_once './include/header.php';

/* Вывод информации о стране
------------------------------------------------------- */
$sql0 = "SELECT 
                `col_title_". $_SESSION['locale'] ."` AS `col_title`
		   FROM 
		   	    `tbl_countries`
		  WHERE 
		        `col_id` = ". (int)$_GET['id'];
$query0 = mysqli_query($link, $sql0);
$row0 = mysqli_fetch_assoc($query0);


/* Вывод статей
------------------------------------------------------- */
$articles = ''; //статьи

$sql = "SELECT 
			   `col_id`,
			   `col_title_". $_SESSION['locale'] ."` AS `col_title`
		  FROM 
			   `tbl_info`
		 WHERE 
		       `col_status` = 3 AND `col_country_id` = ". (int)$_GET['id'] ."
	  ORDER BY 
	           `col_id` DESC ";
$query = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($query)) {
	$articles .= templateInfoArticle($row);
}
?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<a href="/info.php"><?=$ini_file['nav']['link3']?></a>
		<span><?=$row0['col_title']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<div class="info-articles">
	<div class="wrap">
		<h1 class="page-title"><?=$row0['col_title']?></h1>
		<ul class="content"><?=$articles?></ul>
	</div> <!-- /.wrap -->
</div> <!-- /.info-articles -->
	
<?php include_once './include/footer.php';