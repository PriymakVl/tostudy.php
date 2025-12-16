<?php
include_once './include/header.php';

/* Вывод отзывов о сервисе
------------------------------------------------------- */
$reviews = ''; //отзывы

$sql = "SELECT 
			   `col_username`,
			   `col_comment`,
			   `col_date`
		  FROM  
			   `tbl_reviews`
	     WHERE 
			   `col_status` = 3 ";
$query = mysqli_query($link, $sql);

if (mysqli_num_rows($query) > 0) {
	while ($row = mysqli_fetch_assoc($query)) {
		$reviews .= templateReview($row);
	}
}
?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['pages']['reviews']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<section class="reviews-page">
	<div class="wrap">
		<h1 class="page-title"><?=$ini_file['reviews']['title']?></h1>
		<?=$reviews?>
	</div> <!-- /.wrap -->
</section> <!-- /.section-reviews -->

	
<?php include_once './include/footer.php';