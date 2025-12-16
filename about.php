<?php include_once './include/header.php'; ?>

<div id="breadcrumbs">
	<div class="wrap">
		<a href="/"><?=$ini_file['pages']['home']?></a>
		<span><?=$ini_file['nav']['link1']?></span>
	</div> <!-- /.wrap -->
</div> <!-- /#breadcrumbs -->

<div id="other-pages">
	<div class="wrap">
		<h1 class="page-title"><?=$ini_file['nav']['link1']?></h1>
		<div class="content"><?=$row['col_text']?></div>
	</div> <!-- /.wrap -->
</div> <!-- /#other-pages -->

	
<?php include_once './include/footer.php';