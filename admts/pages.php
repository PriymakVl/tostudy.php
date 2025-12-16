<?php 
include_once './include_a/header.php';

$sql = "SELECT `col_id`, `col_title_ru` FROM `tbl_pages` ORDER BY `col_id` ";
$query = mysqli_query($link, $sql);
mysqli_close($link);

$data = '';

if (mysqli_num_rows($query) > 0) {

	while ($row = mysqli_fetch_assoc($query)) {
		
		$url = './page_edit.php?id='. $row['col_id'];
		
		$data .= '<li class="item">
			<div class="title">'. $row['col_title_ru'] .'</div>
			<div class="action">
				<a href="'. $url .'" class="icon2">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M990,418.3v462.8C990,941,941,990,881.1,990H118.9C59,990,10,941,10,881.1V118.9C10,59,59,10,118.9,10h462.7v40.8H130.3c-54.9,0-79.4,24.5-79.4,79.4v739.6c0,54.9,24.5,79.4,79.4,79.4h739.5c54.9,0,79.4-24.5,79.4-79.4V418.3H990z M882.7,59.5l57.7,57.7c15.9,15.9,15.9,41.8,0,57.7l-28.9,28.9L367.2,748.2v0H251.7V632.8L796.1,88.4l0,0L825,59.5C840.9,43.6,866.8,43.6,882.7,59.5z M796.1,146.1L295,647.2l-2,59.7l59.7-2v0l501.1-501L796.1,146.1z M853.8,88.4L825,117.2l57.8,57.8l28.9-28.9L853.8,88.4z"></path>
					</svg>
				</a>
			</div>
		</li>';
	}
}
?>
<div id="wrap-content">
	<div class="header">
    	<h1>Страницы</h1>
    </div>
    <div id="content" class="pages">
        <div class="head">
			<div class="title">Страница</div>
			<div class="action">Редактировать</div>
		</div>
        <ul class="wrap-items"><?=$data?></ul>
    </div> <!-- /#content -->
</div> <!-- /#wrap-content -->

<?php include_once './include_a/footer.php';