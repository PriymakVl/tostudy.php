<?php include_once './include_a/header.php';

$sql = "SELECT 
			   `col_id`,
			   `col_username`,
			   `col_email`,
			   `col_comment`,
			   `col_date`,
			   `col_status`
		  FROM 
			   `tbl_feedback`
	  ORDER BY 
			   `col_id` ";
$query = mysqli_query($link, $sql);
mysqli_close($link);

$data = '';

if (mysqli_num_rows($query) > 0) {

	while ($row = mysqli_fetch_assoc($query)) {
		
		$status_class = 'new';
		
		if ($row['col_status'] == 4) {
			$status_class = 'ok';
		}
		
		$data .= '<tr id="js-item'. $row['col_id'] .'">
			<td class="column">'. $row['col_id'] .'</td>
			<td class="column">'. $row['col_username'] .'</td>
			<td class="column">'. $row['col_email'] .'</td>
			<td class="column">'. $row['col_comment'] .'</td>
			<td class="column" data-order="'. $row['col_date'] .'">'. formatDate($row['col_date'], true) .'</td>
			<td class="column" data-order="'. $row['col_status'] .'">
				<div class="select '. $status_class .' js-open-form-select js-open-status">
					<span>'. $arr_status[$row['col_status']] .'</span>
					<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M5.65656 5.69492L9.69697 1.72882C10.101 1.32204 10.101 0.711867 9.69697 0.305087C9.29293 -0.101693 8.68687 -0.101693 8.28283 0.305087L4.94949 3.55932L1.71717 0.305085C1.31313 -0.101695 0.70707 -0.101695 0.30303 0.305085C0.101009 0.508475 -1.11131e-07 0.711864 -1.77809e-07 1.01695C-2.22261e-07 1.22034 0.101009 1.52542 0.303029 1.72881L4.34343 5.69492C4.64646 6.1017 5.35353 6.1017 5.65656 5.69492Z" fill="#4d4d4d"></path>
					</svg>
					<div class="options options2 js-form-select">
						<a href="#" class="js-status" data-status="1" data-id="'. $row['col_id'] .'" data-action="feedback">ожидание</a>
						<a href="#" class="js-status" data-status="4" data-id="'. $row['col_id'] .'" data-action="feedback">обработано</a>
					</div>
				</div>
			</td>
		</tr>';
	}
}
?>
<div id="wrap-content">
	<div class="header">
    	<h1>Обратная связь</h1>
    </div>
    <div id="content">
        <table id="js-data-table" class="data-table js-table3">
			<thead class="head">
				<tr>
					<th class="column">ID заявки</th>
					<th class="column">Имя</th>
					<th class="column">Email</th>
					<th class="column">Текст сообщения</th>
					<th class="column">Дата добавления</th>
					<th class="column">Статус</th>
				</tr>
			</thead>
			<tbody><?=$data?></tbody>
		</table>
    </div> <!-- /#content -->
</div> <!-- /#wrap-content -->

<?php include_once './include_a/footer.php';