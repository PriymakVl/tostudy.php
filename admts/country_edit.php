<?php
include_once './include_a/header.php';

if (! empty($_GET['act']) && $_GET['act'] == 'edit') {
	$action = 'edit';
	$button = 'Сохранить';
	$title = 'Редактирование страны';

	$sql = "SELECT 
			       `col_id`,
				   `col_language_id`,
				   
				   `col_title_en`,
				   `col_title_es`,
				   `col_title_ua`,
				   `col_title_ru`,
				   `col_title_cn`,
				   
				   `col_img`,
				   `col_flag`
		      FROM 
			       `tbl_countries`
		     WHERE 
				   `col_id` = ". (int)$_GET['id'];
	$query = mysqli_query($link, $sql);

	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
	}
	
} else {
	$action = 'add';
	$button = 'Добавить';
	$title = 'Новая страна';
}


/* Вывод языков
------------------------------------------------------- */
$sql2 = "SELECT `col_id`, `col_title_ru` FROM `tbl_languages` ORDER BY `col_id` ";
$query2 = mysqli_query($link, $sql2);

$opt = array(); //языки
$opt0 = array(); //первый язык
$i = 0;

while ($row2 = mysqli_fetch_assoc($query2)) {
	$opt[$row2['col_id']] = $row2['col_title_ru'];
	
	if ($i == 0) {
		$opt0[0] = $row2['col_id'];
		$opt0[1] = $row2['col_title_ru'];
	}
	
	$i ++;
}
?>

<div id="wrap-content" class="settings">
	<div class="header">
		<a href="./countries.php">
			<svg width="34" height="34" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" fill="#8A73E5">
				<path d="M500,10C229.4,10,10,229.4,10,500c0,270.6,219.4,490,490,490c270.6,0,490-219.4,490-490C990,229.4,770.6,10,500,10z M500,952.5C250.1,952.5,47.5,749.9,47.5,500C47.5,250.1,250.1,47.5,500,47.5c243.6,0,442.2,192.5,452.1,433.6H432.6l156.5-156.5c7.4-7.4,7.4-19.4,0-26.8c-7.4-7.4-19.4-7.4-26.8,0L373.8,486.3c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.2,0.2-0.3,0.3c-7.4,7.4-7.4,19.4,0,26.8l188.5,188.5c7.4,7.4,19.4,7.4,26.8,0c7.4-7.4,7.4-19.4,0-26.8L432,518.8h520.1C942.2,760,743.6,952.5,500,952.5z"/>
			</svg>
		</a>
    	<h1><?=$title?></h1>
    </div>
    <div class="content content-form fs-input fs-form">
		
		<div class="input">
			<label class="input__label">Язык</label>
			<div class="input__field input__select js-open-form-select" id="js-language-select" data-value="<?=$row['col_language_id'] ?? $opt0[0]?>">
				<span><?=(! empty($row['col_language_id'])) ? $opt[$row['col_language_id']] : $opt0[1]?></span>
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
			<label class="input__label input__label2">
				<div>Изображение</div>
				<div>
					<a href="#" class="icon2 js-file" data-wrap="#js-img" data-folder="countries"><?=$icons['upload']?></a>
					<a href="#" class="icon2 js-reset-file" data-wrap="#js-img"><?=$icons['reset']?></a>
				</div>
			</label>
			<div id="js-img" data-value="<?=$row['col_img'] ?? ''?>">
				<?=(! empty($row['col_img'])) ? '<img src="/img/countries/'. $row['col_img'] .'" alt="">' : ''?>
			</div>
		</div> <!-- /.input -->
		
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Флаг</div>
				<div>
					<a href="#" class="icon2 js-file" data-wrap="#js-flag" data-folder="countries/flags"><?=$icons['upload']?></a>
					<a href="#" class="icon2 js-reset-file" data-wrap="#js-flag"><?=$icons['reset']?></a>
				</div>
			</label>
			<div id="js-flag" data-value="<?=$row['col_flag'] ?? ''?>">
				<?=(! empty($row['col_flag'])) ? '<img src="/img/countries/flag/'. $row['col_flag'] .'" alt="">' : ''?>
			</div>
		</div> <!-- /.input -->

		<div class="action">
			<a href="#" class="button" id="js-country" data-id="<?=$row['col_id'] ?? ''?>" data-action="<?=$action?>"><?=$button?></a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->


<form id="upload" method="post" action="./handlers_a/upload.php" enctype="multipart/form-data">
	<input type="file" name="files" id="photoupload" class="js-form" />
</form>

<?php include_once './include_a/footer.php';