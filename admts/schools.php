<?php include_once './include_a/header.php';

$sql = "SELECT 
			   t1.`col_id`,
			   t1.`col_title`,
			   t1.`col_url`,
			   t1.`col_img_mini`,
			   t1.`col_home_page`,
			   t3.`col_title_ru` AS `col_country_title`,
			   t4.`col_title_ru` AS `col_language_title`
		  FROM 
			   `tbl_schools` t1
	 LEFT JOIN
               `tbl_cities` t2 ON t2.`col_id` = t1.`col_city_id`
	 LEFT JOIN
               `tbl_countries` t3 ON t3.`col_id` = t2.`col_country_id`
	 LEFT JOIN
               `tbl_languages` t4 ON t4.`col_id` = t3.`col_language_id`
	  GROUP BY 
	           t1.`col_id`
	  ORDER BY 
			   t1.`col_id` ";
$query = mysqli_query($link, $sql);
mysqli_close($link);

$data = '';

if (mysqli_num_rows($query) > 0) {

	while ($row = mysqli_fetch_assoc($query)) {
		
		$home_page_class = ($row['col_home_page'] == 1) ? 'ok' : 'no';
		
		$data .= '<tr id="js-item'. $row['col_id'] .'">
			<td class="column">'. $row['col_id'] .'</td>
			<td class="column">'. $row['col_language_title'] .'</td>
			<td class="column">'. $row['col_country_title'] .'</td>
			<td class="column">'. $row['col_title'] .'</td>
			<td class="column"><img src="/img/schools/'. $row['col_img_mini'] .'" alt=""></td>
			
			<td class="column" data-order="'. $row['col_home_page'] .'">
				<div class="select '. $home_page_class .' js-open-form-select js-open-home-page">
					<span>'. $arr_home_page[$row['col_home_page']] .'</span>
					<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M5.65656 5.69492L9.69697 1.72882C10.101 1.32204 10.101 0.711867 9.69697 0.305087C9.29293 -0.101693 8.68687 -0.101693 8.28283 0.305087L4.94949 3.55932L1.71717 0.305085C1.31313 -0.101695 0.70707 -0.101695 0.30303 0.305085C0.101009 0.508475 -1.11131e-07 0.711864 -1.77809e-07 1.01695C-2.22261e-07 1.22034 0.101009 1.52542 0.303029 1.72881L4.34343 5.69492C4.64646 6.1017 5.35353 6.1017 5.65656 5.69492Z" fill="#4d4d4d"></path>
					</svg>
					<div class="options options2 js-form-select">
						<a href="#" class="js-home-page" data-status="1" data-id="'. $row['col_id'] .'" data-action="schools">да</a>
						<a href="#" class="js-home-page" data-status="0" data-id="'. $row['col_id'] .'" data-action="schools">нет</a>
					</div>
				</div>
			</td>
			
			<td class="column">
				<a href="'. $config['url'].str_replace('/detail', 'detail', $row['col_url']) .'" class="icon2" data-id="'. $row['col_id'] .'">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<g transform="translate(0.000000,290.000000) scale(0.100000,-0.100000)">
							<path d="M4336.6,676.3c-629.4-87.4-1120.8-242.8-1664.7-520.6c-602.2-310.8-858.6-518.7-1820.1-1482.1L100-2082.1l819.7-815.8c924.6-918.8,1085.9-1054.8,1594.8-1346.2c1243.2-716.8,2799.2-856.7,4170.6-378.8c561.4,194.2,1070.3,481.7,1544.3,874.1c106.8,87.4,526.4,493.4,932.4,899.4l738.2,740.1l-747.9,749.8c-411.8,411.8-833.3,819.7-940.2,907.2C7514.6,128.5,6718.2,493.7,5803.2,653C5490.5,705.4,4643.5,721,4336.6,676.3z M5572.1,348c646.9-85.5,1237.4-283.6,1781.3-602.2c446.8-260.3,641-423.5,1390.8-1169.4l689.6-683.8l-602.2-606.1c-330.2-332.2-685.7-674.1-786.7-759.5c-557.5-468.1-1198.5-792.5-1907.5-965.4c-406-99.1-641-126.3-1103.3-126.3c-441-2-627.4,17.5-1019.8,99.1c-724.6,151.5-1491.9,530.3-2059.1,1021.8c-116.5,101-477.9,450.7-802.3,775.1l-586.6,590.5l683.8,679.9c701.2,697.4,880,850.8,1258.7,1085.9c545.8,338,1287.9,596.4,1913.4,666.3C4684.3,384.9,5319.6,381.1,5572.1,348z"/><path d="M4703.8,45c-699.3-91.3-1361.7-578.9-1660.8-1227.7c-371-804.2-219.5-1738.6,388.5-2381.5c922.7-977.1,2490.3-881.9,3296.5,200.1c310.8,415.7,462.3,969.3,407.9,1482.1C7007.6-660.1,5917.8,202.3,4703.8,45z M5070.9-953.5c58.3-29.1,95.2-106.8,83.5-176.8c-11.7-77.7-81.6-118.5-240.9-139.9c-406-54.4-683.8-332.2-738.2-738.2c-25.2-176.8-66-237-163.2-237c-91.3,0-122.4,17.5-155.4,83.5c-23.3,42.7-27.2,85.5-17.5,167.1c68,600.2,530.3,1035.4,1132.5,1068.4C4997.1-926.3,5041.8-937.9,5070.9-953.5z"/>
						</g>
					</svg>
				</a>
				<a href="./school_edit.php?id='. $row['col_id'] .'&act=edit" class="icon2">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M990,418.3v462.8C990,941,941,990,881.1,990H118.9C59,990,10,941,10,881.1V118.9C10,59,59,10,118.9,10h462.7v40.8H130.3c-54.9,0-79.4,24.5-79.4,79.4v739.6c0,54.9,24.5,79.4,79.4,79.4h739.5c54.9,0,79.4-24.5,79.4-79.4V418.3H990z M882.7,59.5l57.7,57.7c15.9,15.9,15.9,41.8,0,57.7l-28.9,28.9L367.2,748.2v0H251.7V632.8L796.1,88.4l0,0L825,59.5C840.9,43.6,866.8,43.6,882.7,59.5z M796.1,146.1L295,647.2l-2,59.7l59.7-2v0l501.1-501L796.1,146.1z M853.8,88.4L825,117.2l57.8,57.8l28.9-28.9L853.8,88.4z"/>
					</svg>
				</a>
				<a href="#" class="icon2 js-school-delete" data-id="'. $row['col_id'] .'">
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
    	<h1>Каталог школ</h1>
		<a href="./school_edit.php" class="button">Новая школа</a>
    </div>
    <div id="content">
        <table id="js-data-table" class="data-table js-table7">
			<thead class="head">
				<tr>
					<th class="column">ID школы</th>
					<th class="column">Язык</th>
					<th class="column">Страна</th>
					<th class="column">Название</th>
					<th class="column">Изображение</th>
					<th class="column">На главной</th>
					<th class="column">Действие</th>
				</tr>
			</thead>
			<tbody><?=$data?></tbody>
		</table>
    </div> <!-- /#content -->
</div> <!-- /#wrap-content -->

<?php include_once './include_a/footer.php';