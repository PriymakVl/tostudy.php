<?php
include_once './include_a/header.php';

$sql = "SELECT 
			   `col_id`,
			   `col_meta_title`,
			   `col_meta_description`,
			   `col_meta_keywords`,
			   `col_title_ru`,
			   `col_text_en`,
			   `col_text_es`,
			   `col_text_ua`,
			   `col_text_ru`,
			   `col_text_cn`
		  FROM  
			   `tbl_pages`
		 WHERE 
			   `col_id` = ". (int)$_GET['id'];
$query = mysqli_query($link, $sql);
	
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_assoc($query);
}
?>

<div id="wrap-content" class="settings">
	<div class="header">
		<a href="./pages.php">
			<svg width="34" height="34" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" fill="#8A73E5">
				<path d="M500,10C229.4,10,10,229.4,10,500c0,270.6,219.4,490,490,490c270.6,0,490-219.4,490-490C990,229.4,770.6,10,500,10z M500,952.5C250.1,952.5,47.5,749.9,47.5,500C47.5,250.1,250.1,47.5,500,47.5c243.6,0,442.2,192.5,452.1,433.6H432.6l156.5-156.5c7.4-7.4,7.4-19.4,0-26.8c-7.4-7.4-19.4-7.4-26.8,0L373.8,486.3c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.2,0.2-0.3,0.3c-7.4,7.4-7.4,19.4,0,26.8l188.5,188.5c7.4,7.4,19.4,7.4,26.8,0c7.4-7.4,7.4-19.4,0-26.8L432,518.8h520.1C942.2,760,743.6,952.5,500,952.5z"/>
			</svg>
		</a>
    	<h1><?=$row['col_title_ru']?></h1>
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
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language en">en</div>
			</label>
			<div class="fs-editor" id="js-page-text-en"><?=$row['col_text_en']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language es">es</div>
			</label>
			<div class="fs-editor" id="js-page-text-es"><?=$row['col_text_es']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language ua">ua</div>
			</label>
			<div class="fs-editor" id="js-page-text-ua"><?=$row['col_text_ua']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language ru">ru</div>
			</label>
			<div class="fs-editor" id="js-page-text-ru"><?=$row['col_text_ru']?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Описание</div>
				<div class="language cn">cn</div>
			</label>
			<div class="fs-editor" id="js-page-text-cn"><?=$row['col_text_cn']?></div>
		</div>
		
		<div class="action">
			<a href="#" class="button" id="js-page" data-id="<?=$row['col_id']?>">Сохранить</a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->

<?php include_once './include_a/footer.php';