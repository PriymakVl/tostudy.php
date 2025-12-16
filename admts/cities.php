<?php include_once './include_a/header.php';

$sql = "SELECT 
			   t1.`col_id`,
			   t1.`col_title_ru`,
			   t1.`col_img`,
			   t3.`col_id` AS `col_language_id`,
			   t3.`col_title_ru` AS `col_language_title`
		  FROM 
			   `tbl_cities` t1
	 LEFT JOIN
	           `tbl_countries` t2 ON t2.`col_id` = t1.`col_country_id`
	 LEFT JOIN 
               `tbl_languages` t3 ON t3.`col_id` = t2.`col_language_id`
	  GROUP BY 
	           t1.`col_id`
	  ORDER BY 
			   t1.`col_id` ";
$query = mysqli_query($link, $sql);
mysqli_close($link);

$data = '';

if (mysqli_num_rows($query) > 0) {

	while ($row = mysqli_fetch_assoc($query)) {
		
		$data .= '<tr id="js-item'. $row['col_id'] .'">
			<td class="column">'. $row['col_id'] .'</td>
			<td class="column">'. $row['col_title_ru'] .'</td>
			<td class="column">'. $row['col_language_id'] .'</td>
			<td class="column">'. $row['col_language_title'] .'</td>
			<td class="column"><img src="/img/cities/'. $row['col_img'] .'" alt=""></td>
			<td class="column">
				<a href="./city_edit.php?id='. $row['col_id'] .'&act=edit" class="icon2">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M990,418.3v462.8C990,941,941,990,881.1,990H118.9C59,990,10,941,10,881.1V118.9C10,59,59,10,118.9,10h462.7v40.8H130.3c-54.9,0-79.4,24.5-79.4,79.4v739.6c0,54.9,24.5,79.4,79.4,79.4h739.5c54.9,0,79.4-24.5,79.4-79.4V418.3H990z M882.7,59.5l57.7,57.7c15.9,15.9,15.9,41.8,0,57.7l-28.9,28.9L367.2,748.2v0H251.7V632.8L796.1,88.4l0,0L825,59.5C840.9,43.6,866.8,43.6,882.7,59.5z M796.1,146.1L295,647.2l-2,59.7l59.7-2v0l501.1-501L796.1,146.1z M853.8,88.4L825,117.2l57.8,57.8l28.9-28.9L853.8,88.4z"/>
					</svg>
				</a>
				<a href="#" class="icon2 js-city-delete" data-id="'. $row['col_id'] .'">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M990,213.3H826.7v714.5c0,22.6-18.3,40.9-40.9,40.9H214.2c-22.5,0-40.9-18.3-40.9-40.9V213.3H10v-39.1h285.8V72.1c0-22.6,18.3-40.8,40.9-40.8h326.6c22.5,0,40.9,18.3,40.9,40.8v102.1H990V213.3z M664.3,92c0-11.3-9.1-20.4-20.4-20.4H357.1c-11.3,0-20.4,9.1-20.4,20.4v82.2h327.6V92z M785.8,213.3H214.2v694.1c0,11.3,9.1,20.4,20.4,20.4h530.9c11.2,0,20.4-9.1,20.4-20.4V213.3z M581.7,376.6h40.8v387.9h-40.8V376.6z M377.5,376.6h40.8v387.9h-40.8V376.6z"/>
					</svg>
				</a>
			</td>
		</tr>';
	}
}
?>
<div id="wrap-content">
	<div class="header">
    	<h1>Города</h1>
		<a href="./city_edit.php" class="button">Новый город</a>
    </div>
    <div id="content">
        <table id="js-data-table" class="data-table js-table2">
			<thead class="head">
				<tr>
					<th class="column">ID города</th>
					<th class="column">Название города</th>
					<th class="column">ID языка</th>
					<th class="column">Название языка</th>
					<th class="column">Изображение</th>
					<th class="column">Действие</th>
				</tr>
			</thead>
			<tbody><?=$data?></tbody>
		</table>
    </div> <!-- /#content -->
</div> <!-- /#wrap-content -->

<?php include_once './include_a/footer.php';