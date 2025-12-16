<?php
include_once './include_a/header.php';

if (! empty($_GET['act']) && $_GET['act'] == 'edit') {
	$action = 'edit';
	$button = 'Сохранить';
	$title = 'Редактирование жилья';

	$sql = "SELECT 
			       `col_id`,
				   `col_school_id`,
				   
				   `col_title_en`,
				   `col_title_es`,
				   `col_title_ua`,
				   `col_title_ru`,
				   `col_title_cn`,
				   
				   `col_price`
		      FROM 
			       `tbl_accommodation`
		     WHERE 
				   `col_id` = ". (int)$_GET['id'];
	$query = mysqli_query($link, $sql);
	
	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
	}
	
} else {
	$action = 'add';
	$button = 'Добавить';
	$title = 'Новое жилье';
}


/* Вывод школ
------------------------------------------------------- */
$sql2 = "SELECT
                `col_id`,
				`col_title`
		   FROM 
		        `tbl_schools`
	   GROUP BY 
	            `col_id` ";
$query2 = mysqli_query($link, $sql2);

$opt = array(); //школы
$opt0 = array(); //первая школа

while ($row2 = mysqli_fetch_assoc($query2)) {
	$opt[$row2['col_id']] = $row2['col_title'];
	
	if (! array_key_exists($row2['col_group'], $opt0)) {
		$opt0[0] = $row2['col_id'];
		$opt0[1] = $row2['col_title'];
	}
}
?>

<div id="wrap-content" class="settings">
	<div class="header">
		<a href="./accommodation.php">
			<svg width="34" height="34" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" fill="#8A73E5">
				<path d="M500,10C229.4,10,10,229.4,10,500c0,270.6,219.4,490,490,490c270.6,0,490-219.4,490-490C990,229.4,770.6,10,500,10z M500,952.5C250.1,952.5,47.5,749.9,47.5,500C47.5,250.1,250.1,47.5,500,47.5c243.6,0,442.2,192.5,452.1,433.6H432.6l156.5-156.5c7.4-7.4,7.4-19.4,0-26.8c-7.4-7.4-19.4-7.4-26.8,0L373.8,486.3c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.2,0.2-0.3,0.3c-7.4,7.4-7.4,19.4,0,26.8l188.5,188.5c7.4,7.4,19.4,7.4,26.8,0c7.4-7.4,7.4-19.4,0-26.8L432,518.8h520.1C942.2,760,743.6,952.5,500,952.5z"/>
			</svg>
		</a>
    	<h1><?=$title?></h1>
    </div>
    <div class="content content-form fs-input fs-form">
		
		<div class="input">
			<label class="input__label">Школа</label>
			<div class="input__field input__select js-open-form-select" id="js-school-select" data-value="<?=$row['col_school_id'] ?? $opt0[0]?>">
				<span><?=(! empty($row['col_school_id'])) ? $opt[$row['col_school_id']] : $opt0[1]?></span>
				<div class="button-group button-group2 js-form-select"><?=selectOptions($opt)?></div>
			</div>
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Название</div>
				<div class="language en">en</div>
			</label>
			<input class="input__field" type="text" id="js-title-en" value="<?=$row['col_title_en'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Название</div>
				<div class="language es">es</div>
			</label>
			<input class="input__field" type="text" id="js-title-es" value="<?=$row['col_title_es'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Название</div>
				<div class="language ua">ua</div>
			</label>
			<input class="input__field" type="text" id="js-title-ua" value="<?=$row['col_title_ua'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Название</div>
				<div class="language ru">ru</div>
			</label>
			<input class="input__field" type="text" id="js-title-ru" value="<?=$row['col_title_ru'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Название</div>
				<div class="language cn">cn</div>
			</label>
			<input class="input__field" type="text" id="js-title-cn" value="<?=$row['col_title_cn'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Цена за неделю</label>
			<input class="input__field" type="text" id="js-price" value="<?=$row['col_price'] ?? ''?>">
		</div>

		<div class="action">
			<a href="#" class="button" id="js-accommodation" data-id="<?=$row['col_id'] ?? ''?>" data-action="<?=$action?>"><?=$button?></a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->

<?php include_once './include_a/footer.php';