<?php
include_once './include_a/header.php';

$fields = ''; //поля стоимости курса

if (! empty($_GET['act']) && $_GET['act'] == 'edit') {
	$action = 'edit';
	$button = 'Сохранить';
	$title = 'Редактирование курса';

	$sql = "SELECT 
			       `col_id`,
				   `col_school_id`,
				   
				   `col_title_en`,
				   `col_title_es`,
				   `col_title_ua`,
				   `col_title_ru`,
				   `col_title_cn`,
				   
				   `col_description_en`,
				   `col_description_es`,
				   `col_description_ua`,
				   `col_description_ru`,
				   `col_description_cn`,
				   
				   `col_price`
		      FROM 
			       `tbl_courses`
		     WHERE 
				   `col_id` = ". (int)$_GET['id'];
	$query = mysqli_query($link, $sql);
	
	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
		
		//поля стоимости курса
		$price = explode(',', $row['col_price']);
		$i = 1;
		
		while ($value = current($price)) {
			$value .= ':'. $i;
			$fields .= templateFields($value);
			$i ++;
			next($price);
		}
		//__________________
		
	}
	
} else {
	$action = 'add';
	$button = 'Добавить';
	$title = 'Новый курс';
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
		<a href="./courses.php">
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
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language en">en</div>
			</label>
			<textarea class="input__field input__text" id="js-description-en"><?=$row['col_description_en'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language es">es</div>
			</label>
			<textarea class="input__field input__text" id="js-description-es"><?=$row['col_description_es'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language ua">ua</div>
			</label>
			<textarea class="input__field input__text" id="js-description-ua"><?=$row['col_description_ua'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language ru">ru</div>
			</label>
			<textarea class="input__field input__text" id="js-description-ru"><?=$row['col_description_ru'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language cn">cn</div>
			</label>
			<textarea class="input__field input__text" id="js-description-cn"><?=$row['col_description_cn'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Цена</div>
				<div>
					<a href="#" class="icon2" id="js-price-add">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
						<path d="M480.4,764.2c-16.7,0-30.2-13.5-30.2-30.2V530.4H246.6c-16.7,0-30.2-13.5-30.2-30.2c0-16.7,13.5-30.2,30.2-30.2h203.6V266.4c0-16.7,13.5-30.2,30.2-30.2c16.7,0,30.2,13.5,30.2,30.2v203.6h203.6c16.7,0,30.2,13.5,30.2,30.2c0,16.7-13.5,30.2-30.2,30.2H510.6V734C510.6,750.7,497,764.2,480.4,764.2z M826.6,846.5c-191.3,191.4-501.6,191.4-693,0c-45.6-45.6-80-98.1-103.8-153.9l37.4-28.1C89,719.1,121.8,770.4,166,814.6c173.6,173.6,455.1,173.6,628.8,0c173.6-173.6,173.6-455.2,0-628.8C621.1,12.2,339.6,12.2,166,185.8c-39.2,39.2-69.1,84-90.5,131.8l-41.7-18.5c23.7-52.7,56.7-102.3,100-145.5c191.4-191.4,501.6-191.4,693,0C1018,344.9,1018,655.1,826.6,846.5z"/>
						</svg>
					</a>
				</div>
			</label>
			<div id="js-price-group"><?=$fields?></div>
		</div>
		
		
		<div class="action">
			<a href="#" class="button" id="js-course" data-id="<?=$row['col_id'] ?? ''?>" data-action="<?=$action?>"><?=$button?></a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->

<?php include_once './include_a/footer.php';