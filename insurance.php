<?php include_once './include/header.php'; ?>

<?php

$sql = "SELECT * FROM `tbl_pages` WHERE `col_id` = 4";
$query = mysqli_query($link, $sql);
$row = mysqli_fetch_assoc($query);

?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$row['col_title_ru']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<div id="other-pages">
	<div class="wrap">
		<h1 class="page-title"><?=$row['col_title_ru']?></h1>
		<div class="content"><?=$row['col_text_ru']?></div>
	</div> <!-- /.wrap -->
</div> <!-- /#other-pages -->

	
<?php include_once './include/footer.php';