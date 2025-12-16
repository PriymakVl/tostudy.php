<?php
include_once './include/header.php';

/* Вывод стран
------------------------------------------------------- */
$languages = ''; //страны
$countries = '';

$sql = "SELECT 
			   `col_id`,
			   `col_title_". $_SESSION['locale'] ."` AS `col_title`,
			   `col_flag`
		  FROM 
			   `tbl_countries`
	  GROUP BY
			   `col_title_". $_SESSION['locale'] ."`
	  ORDER BY 
			   `col_title_". $_SESSION['locale'] ."` ";
$query = mysqli_query($link, $sql);

if (mysqli_num_rows($query) > 0) {
	while ($row = mysqli_fetch_assoc($query)) {
		$countries .= templateInfoCountry($row);
	}
}
?>


<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['nav']['link3']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->


<div class="countries-info">
	<div class="wrap">
		<h1 class="page-title"><?=$ini_file['nav']['link3']?></h1>
		<div class="content"><?=$countries?></div>
	</div> <!-- /.wrap -->
</div> <!-- /.countries-info -->


<?php include_once './include/footer.php';