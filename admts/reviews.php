<?php include_once './include_a/header.php';

$sql = "SELECT 
			   `col_id`,
			   `col_username`,
			   `col_comment`,
			   `col_status`,
			   `col_home_page`
		  FROM 
			   `tbl_reviews`
	  ORDER BY 
			   `col_id` ";
$query = mysqli_query($link, $sql);
mysqli_close($link);

$data = '';

if (mysqli_num_rows($query) > 0) {

	while ($row = mysqli_fetch_assoc($query)) {
				
		$status_class = ($row['col_status'] == 3) ? 'ok' : 'no';
		$home_page_class = ($row['col_home_page'] == 1) ? 'ok' : 'no';
		
		$data .= '<tr id="js-item'. $row['col_id'] .'">
			<td class="column">'. $row['col_id'] .'</td>
			<td class="column">'. $row['col_username'] .'</td>
			<td class="column"><div class="description">'. $row['col_comment'] .'</div></td>
			<td class="column" data-order="'. $row['col_status'] .'">
				<div class="select '. $status_class .' js-open-form-select js-open-status">
					<span>'. $arr_review[$row['col_status']] .'</span>
					<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M5.65656 5.69492L9.69697 1.72882C10.101 1.32204 10.101 0.711867 9.69697 0.305087C9.29293 -0.101693 8.68687 -0.101693 8.28283 0.305087L4.94949 3.55932L1.71717 0.305085C1.31313 -0.101695 0.70707 -0.101695 0.30303 0.305085C0.101009 0.508475 -1.11131e-07 0.711864 -1.77809e-07 1.01695C-2.22261e-07 1.22034 0.101009 1.52542 0.303029 1.72881L4.34343 5.69492C4.64646 6.1017 5.35353 6.1017 5.65656 5.69492Z" fill="#4d4d4d"></path>
					</svg>
					<div class="options options2 js-form-select">
						<a href="#" class="js-status" data-status="3" data-id="'. $row['col_id'] .'" data-action="reviews">да</a>
						<a href="#" class="js-status" data-status="0" data-id="'. $row['col_id'] .'" data-action="reviews">нет</a>
					</div>
				</div>
			</td>
			<td class="column" data-order="'. $row['col_home_page'] .'">
				<div class="select '. $home_page_class .' js-open-form-select js-open-home-page">
					<span>'. $arr_home_page[$row['col_home_page']] .'</span>
					<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M5.65656 5.69492L9.69697 1.72882C10.101 1.32204 10.101 0.711867 9.69697 0.305087C9.29293 -0.101693 8.68687 -0.101693 8.28283 0.305087L4.94949 3.55932L1.71717 0.305085C1.31313 -0.101695 0.70707 -0.101695 0.30303 0.305085C0.101009 0.508475 -1.11131e-07 0.711864 -1.77809e-07 1.01695C-2.22261e-07 1.22034 0.101009 1.52542 0.303029 1.72881L4.34343 5.69492C4.64646 6.1017 5.35353 6.1017 5.65656 5.69492Z" fill="#4d4d4d"></path>
					</svg>
					<div class="options options2 js-form-select">
						<a href="#" class="js-home-page" data-status="1" data-id="'. $row['col_id'] .'" data-action="reviews">да</a>
						<a href="#" class="js-home-page" data-status="0" data-id="'. $row['col_id'] .'" data-action="reviews">нет</a>
					</div>
				</div>
			</td>
			<td class="column">
				<a href="#" class="icon2 js-client-edit" data-id="'. $row['col_id'] .'">
					<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M990,418.3v462.8C990,941,941,990,881.1,990H118.9C59,990,10,941,10,881.1V118.9C10,59,59,10,118.9,10h462.7v40.8H130.3c-54.9,0-79.4,24.5-79.4,79.4v739.6c0,54.9,24.5,79.4,79.4,79.4h739.5c54.9,0,79.4-24.5,79.4-79.4V418.3H990z M882.7,59.5l57.7,57.7c15.9,15.9,15.9,41.8,0,57.7l-28.9,28.9L367.2,748.2v0H251.7V632.8L796.1,88.4l0,0L825,59.5C840.9,43.6,866.8,43.6,882.7,59.5z M796.1,146.1L295,647.2l-2,59.7l59.7-2v0l501.1-501L796.1,146.1z M853.8,88.4L825,117.2l57.8,57.8l28.9-28.9L853.8,88.4z"/>
					</svg>
				</a>
				<a href="#" class="icon2 js-client-delete" data-id="'. $row['col_id'] .'">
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
    	<h1>Отзывы постоянных клиентов</h1>
		<a href="#" class="button js-open-modal" data-modal-id="#js-client-add-modal">Новый отзыв</a>
    </div>
    <div id="content">
        <table id="js-data-table" class="data-table js-table6">
			<thead class="head">
				<tr>
					<th class="column">ID отзыва</th>
					<th class="column">Имя</th>	
					<th class="column">Отзыв</th>
					<th class="column">Показывать</th>
					<th class="column">На главной</th>
					<th class="column">Действие</th>
				</tr>
			</thead>
			<tbody><?=$data?></tbody>
		</table>
    </div> <!-- /#content -->
</div> <!-- /#wrap-content -->


<div id="js-client-add-modal" class="fs-box fs-box1">
	<section>
		<div class="fs-form js-form">
			<header class="header">
				<h3>Новый отзыв</h3>
				<i class="fa fa-close fs-close js-close" data-modal-id="#js-client-add-modal"></i>
			</header>
			<div class="fs-input">
				<div class="input">
					<label class="input__label">Имя</label>
					<input class="input__field js-key" type="text" id="js-username-new">
				</div>
				<div class="input">
					<label class="input__label">Отзыв</label>
					<textarea class="input__field input__text" id="js-comment-new"></textarea>
				</div>
			</div> <!-- /.fs-input -->
			<div class="action">
				<a href="#" class="button" id="js-client-add">Добавить</a>
			</div>
		</div>
	</section>
</div> <!-- END id="js-client-add-modal" -->


<div id="js-client-edit-modal" class="fs-box fs-box1">
	<section>
		<div class="fs-form js-form">
			<header class="header">
				<h3>Редактирование отзыва</h3>
				<i class="fa fa-close fs-close js-close" data-modal-id="#js-client-edit-modal"></i>
			</header>
			<div class="fs-input">
				<div class="input">
					<label class="input__label">Имя</label>
					<input class="input__field" type="text" id="js-username-edit">
				</div>
				<div class="input">
					<label class="input__label">Отзыв</label>
					<textarea class="input__field input__text" id="js-comment-edit"></textarea>
				</div>
			</div> <!-- /.fs-input -->
			<div class="action">
				<a href="#" class="button" id="js-client-save">Сохранить</a>
			</div>
		</div>
	</section>
</div> <!-- END id="js-client-edit-modal" -->

<?php include_once './include_a/footer.php';