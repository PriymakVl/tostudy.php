<?php
include_once './include/header.php';

/* Вывод статей
------------------------------------------------------- */
$articles = ''; //статьи

$sql = "SELECT 
			   `col_id`,
			   `col_title_". $_SESSION['locale'] ."` AS `col_title`,
			   `col_img`
		  FROM 
			   `tbl_articles`
		 WHERE 
		       `col_status` = 3
	  ORDER BY 
	           `col_id` DESC ";
$query = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($query)) {
	$articles .= templateArticle($row);
}
?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['nav']['link8']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<div class="articles">
	<div class="wrap">
		<h1 class="page-title"><?=$ini_file['nav']['link8']?></h1>
		<div class="content"><?=$articles?></div>
	</div> <!-- /.wrap -->
</div> <!-- /.articles -->
	
<?php include_once './include/footer.php';