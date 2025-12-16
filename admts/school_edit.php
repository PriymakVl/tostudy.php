<?php
include_once './include_a/header.php';

if (! empty($_GET['act']) && $_GET['act'] == 'edit') {
	$action = 'edit';
	$button = 'Сохранить';
	$title = 'Редактирование школы';
	
	$sql = "SELECT 
				   `col_id`,
				   `col_city_id`,
				   `col_meta_title`,
				   `col_meta_description`,
				   `col_meta_keywords`,
				   `col_title`,
				   `col_img_mini`,
				   `col_img`,
				   
				   `col_description_en`,
				   `col_description_es`,
				   `col_description_ua`,
				   `col_description_ru`,
				   `col_description_cn`,
				   
				   `col_about_us_en`,
				   `col_about_us_es`,
				   `col_about_us_ua`,
				   `col_about_us_ru`,
				   `col_about_us_cn`,
				   
				   `col_residence_en`,
				   `col_residence_es`,
				   `col_residence_ua`,
				   `col_residence_ru`,
				   `col_residence_cn`,
				   
				   `col_registration_fee`,
				   `col_currency`,
				   `col_subcategory`,
				   `col_home_page`
			  FROM  
				   `tbl_schools`
			 WHERE 
				   `col_id` = ". (int)$_GET['id'];
	$query = mysqli_query($link, $sql);

	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
	}
	
} else {
	$action = 'add';
	$button = 'Добавить';
	$title = 'Новая школа';
}


/* Вывод городов
------------------------------------------------------- */
$sql2 = "SELECT
                t2.`col_id`,
				t2.`col_title_ru`,
				t4.`col_title_ru` AS `col_language_title`
		   FROM 
		        `tbl_cities` t2		
	  LEFT JOIN 
                `tbl_countries` t3 ON t3.`col_id` = t2.`col_country_id`
	  LEFT JOIN 
                `tbl_languages` t4 ON t4.`col_id` = t3.`col_language_id` 
	   GROUP BY 
	            t2.`col_id`
	   ORDER BY 
	            t4.`col_id`, t2.`col_id` ";
$query2 = mysqli_query($link, $sql2);

$opt = array(); //города
$opt0 = array(); //первый город

while ($row2 = mysqli_fetch_assoc($query2)) {
	$opt[$row2['col_id']] = $row2['col_language_title'] .' - '. $row2['col_title_ru'];
	
	if (! array_key_exists($row2['col_group'], $opt0)) {
		$opt0[0] = $row2['col_id'];
		$opt0[1] = $row2['col_language_title'] .' - '. $row2['col_title_ru'];
	}
}
?>

<div id="wrap-content" class="settings">
	<div class="header">
		<a href="./schools.php">
			<svg width="34" height="34" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" fill="#8A73E5">
				<path d="M500,10C229.4,10,10,229.4,10,500c0,270.6,219.4,490,490,490c270.6,0,490-219.4,490-490C990,229.4,770.6,10,500,10z M500,952.5C250.1,952.5,47.5,749.9,47.5,500C47.5,250.1,250.1,47.5,500,47.5c243.6,0,442.2,192.5,452.1,433.6H432.6l156.5-156.5c7.4-7.4,7.4-19.4,0-26.8c-7.4-7.4-19.4-7.4-26.8,0L373.8,486.3c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.2,0.2-0.3,0.3c-7.4,7.4-7.4,19.4,0,26.8l188.5,188.5c7.4,7.4,19.4,7.4,26.8,0c7.4-7.4,7.4-19.4,0-26.8L432,518.8h520.1C942.2,760,743.6,952.5,500,952.5z"/>
			</svg>
		</a>
    	<h1><?=$title?></h1>
    </div>
    <div class="content content-form fs-input fs-form">
		
		<div class="input">
			<label class="input__label">Title (тег)</label>
			<input class="input__field" type="text" id="js-meta-title" value="<?=$row['col_meta_title'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Description (метатег)</label>
			<input class="input__field" type="text" id="js-meta-description" value="<?=$row['col_meta_description'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Keywords (метатег)</label>
			<input class="input__field" type="text" id="js-meta-keywords" value="<?=$row['col_meta_keywords'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Город</label>
			<div class="input__field input__select js-open-form-select" id="js-city-select" data-value="<?=$row['col_city_id'] ?? $opt0[0]?>">
				<span><?=(! empty($row['col_city_id'])) ? $opt[$row['col_city_id']] : $opt0[1]?></span>
				<div class="button-group button-group2 js-form-select"><?=selectOptions($opt)?></div>
			</div>
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label">Название</label>
			<input class="input__field" type="text" id="js-title" value="<?=$row['col_title'] ?? ''?>">
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Краткое описание</div>
				<div class="language en">en</div>
			</label>
			<textarea class="input__field input__text" id="js-description-en"><?=$row['col_description_en'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Краткое описание</div>
				<div class="language es">es</div>
			</label>
			<textarea class="input__field input__text" id="js-description-es"><?=$row['col_description_es'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Краткое описание</div>
				<div class="language ua">ua</div>
			</label>
			<textarea class="input__field input__text" id="js-description-ua"><?=$row['col_description_ua'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Краткое описание</div>
				<div class="language ru">ru</div>
			</label>
			<textarea class="input__field input__text" id="js-description-ru"><?=$row['col_description_ru'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Краткое описание</div>
				<div class="language cn">cn</div>
			</label>
			<textarea class="input__field input__text" id="js-description-cn"><?=$row['col_description_cn'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>О школе</div>
				<div class="language en">en</div>
			</label>
			<div class="fs-editor" id="js-about-us-en"><?=$row['col_about_us_en']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>О школе</div>
				<div class="language es">es</div>
			</label>
			<div class="fs-editor" id="js-about-us-es"><?=$row['col_about_us_es']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>О школе</div>
				<div class="language ua">ua</div>
			</label>
			<div class="fs-editor" id="js-about-us-ua"><?=$row['col_about_us_ua']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>О школе</div>
				<div class="language ru">ru</div>
			</label>
			<div class="fs-editor" id="js-about-us-ru"><?=$row['col_about_us_ru']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>О школе</div>
				<div class="language cn">cn</div>
			</label>
			<div class="fs-editor" id="js-about-us-cn"><?=$row['col_about_us_cn']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Проживание</div>
				<div class="language en">en</div>
			</label>
			<div class="fs-editor" id="js-residence-en"><?=$row['col_residence_en']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Проживание</div>
				<div class="language es">es</div>
			</label>
			<div class="fs-editor" id="js-residence-es"><?=$row['col_residence_es']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Проживание</div>
				<div class="language ua">ua</div>
			</label>
			<div class="fs-editor" id="js-residence-ua"><?=$row['col_residence_ua']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Проживание</div>
				<div class="language ru">ru</div>
			</label>
			<div class="fs-editor" id="js-residence-ru"><?=$row['col_residence_ru']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Проживание</div>
				<div class="language cn">cn</div>
			</label>
			<div class="fs-editor" id="js-residence-cn"><?=$row['col_residence_cn']?></div>
		</div>
		
		<div class="input">
			<label class="input__label">Регистрационный сбор школы</label>
			<input class="input__field" type="text" id="js-registration-fee" value="<?=$row['col_registration_fee'] ?? ''?>">
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Изображение малое</div>
				<div>
					<a href="#" class="icon2 js-file" data-wrap="#js-img-mini" data-folder="schools"><?=$icons['upload']?></a>
					<a href="#" class="icon2 js-reset-file" data-wrap="#js-img-mini"><?=$icons['reset']?></a>
				</div>
			</label>
			<div id="js-img-mini" data-value="<?=$row['col_img_mini'] ?? ''?>">
				<?=(! empty($row['col_img_mini'])) ? '<img src="/img/schools/'. $row['col_img_mini'] .'" alt="">' : ''?>
			</div>
		</div> <!-- /.input -->
		
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Изображение большое</div>
				<div>
					<a href="#" class="icon2 js-file" data-wrap="#js-img" data-folder="schools/big"><?=$icons['upload']?></a>
					<a href="#" class="icon2 js-reset-file" data-wrap="#js-img"><?=$icons['reset']?></a>
				</div>
			</label>
			<div id="js-img" data-value="<?=$row['col_img'] ?? ''?>">
				<?=(! empty($row['col_img'])) ? '<img src="/img/schools/big/'. $row['col_img'] .'" alt="">' : ''?>
			</div>
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label">Показывать на главной странице</label>
			<div class="input__field input__select js-open-form-select" id="js-home-page" data-value="<?=$row['col_home_page'] ?? 0?>">
				<span><?=(! empty($row['col_home_page'])) ? $arr_home_page[$row['col_home_page']] : $arr_home_page[0]?></span>
				<div class="button-group button-group2 js-form-select"><?=selectOptions($arr_home_page)?></div>
			</div>
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label">Валюта</label>
			<div class="input__field input__select js-open-form-select" id="js-currency" data-value="<?=$row['col_currency'] ?? 0?>">
				<span><?=(! empty($row['col_currency'])) ? $arr_currency[$row['col_currency']] : $arr_currency[0]?></span>
				<div class="button-group button-group2 js-form-select"><?=selectOptions($arr_currency)?></div>	
			</div>
		</div> <!-- /.input -->
		
		<div class="input">
			<label class="input__label">Подкатегория</label>
			<div class="input__field input__select js-open-form-select" id="js-subcategory" data-value="<?=$row['col_subcategory'] ?? 0?>">
				<span><?=(! empty($row['col_subcategory'])) ? $arr_subcategory[$row['col_subcategory']] : $arr_subcategory[0]?></span>
				<div class="button-group button-group2 js-form-select"><?=selectOptions($arr_subcategory)?></div>	
			</div>
		</div> <!-- /.input -->
		
		<div class="action">
			<a href="#" class="button" id="js-school" data-id="<?=$row['col_id'] ?? ''?>" data-action="<?=$action?>"><?=$button?></a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->


<form id="upload" method="post" action="./handlers_a/upload.php" enctype="multipart/form-data">
	<input type="file" name="files" id="photoupload" class="js-form" />
</form>

<?php include_once './include_a/footer.php';