<?php
include_once './include_a/header.php';

$sql = "SELECT 
			   `col_meta_title`,
			   `col_meta_description`,
			   `col_meta_keywords`,
			   `col_tel`,
			   `col_email`,
			   `col_facebook`,
			   `col_instagram`,
			   `col_vk`,
			   `col_ok`,
			   `col_telegram`,
			   `col_address_en`,
			   `col_address_es`,
			   `col_address_ua`,
			   `col_address_ru`,
			   `col_address_cn`,
			   `col_schedule_en`,
			   `col_schedule_es`,
			   `col_schedule_ua`,
			   `col_schedule_ru`,
			   `col_schedule_cn`
		  FROM 
			   `tbl_settings` ";
$query = mysqli_query($link, $sql);
$row = mysqli_fetch_assoc($query);
?>

<div id="wrap-content" class="settings">
	<div class="header">
    	<h1>Настройки</h1>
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
			<label class="input__label">Телефон (WhatsApp)</label>
			<input class="input__field" type="text" id="js-tel" value="<?=$row['col_tel'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Email</label>
			<input class="input__field" type="text" id="js-email" value="<?=$row['col_email'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Facebook</label>
			<input class="input__field" type="text" id="js-facebook" value="<?=$row['col_facebook'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Instagram</label>
			<input class="input__field" type="text" id="js-instagram" value="<?=$row['col_instagram'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">ВКонтакте</label>
			<input class="input__field" type="text" id="js-vk" value="<?=$row['col_vk'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Однокласники</label>
			<input class="input__field" type="text" id="js-ok" value="<?=$row['col_ok'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label">Telegram</label>
			<input class="input__field" type="text" id="js-telegram" value="<?=$row['col_telegram'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Адрес</div>
				<div class="language en">en</div>
			</label>
			<textarea class="input__field input__text" id="js-address-en"><?=$row['col_address_en'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Адрес</div>
				<div class="language es">es</div>
			</label>
			<textarea class="input__field input__text" id="js-address-es"><?=$row['col_address_es'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Адрес</div>
				<div class="language ua">ua</div>
			</label>
			<textarea class="input__field input__text" id="js-address-ua"><?=$row['col_address_ua'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Адрес</div>
				<div class="language ru">ru</div>
			</label>
			<textarea class="input__field input__text" id="js-address-ru"><?=$row['col_address_ru'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Адрес</div>
				<div class="language cn">cn</div>
			</label>
			<textarea class="input__field input__text" id="js-address-cn"><?=$row['col_address_cn'] ?? ''?></textarea>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>График работы</div>
				<div class="language en">en</div>
			</label>
			<input class="input__field" type="text" id="js-schedule-en" value="<?=$row['col_schedule_en'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>График работы</div>
				<div class="language es">es</div>
			</label>
			<input class="input__field" type="text" id="js-schedule-es" value="<?=$row['col_schedule_es'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>График работы</div>
				<div class="language ua">ua</div>
			</label>
			<input class="input__field" type="text" id="js-schedule-ua" value="<?=$row['col_schedule_ua'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>График работы</div>
				<div class="language ru">ru</div>
			</label>
			<input class="input__field" type="text" id="js-schedule-ru" value="<?=$row['col_schedule_ru'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>График работы</div>
				<div class="language cn">cn</div>
			</label>
			<input class="input__field" type="text" id="js-schedule-cn" value="<?=$row['col_schedule_cn'] ?? ''?>">
		</div>
		
		<div class="action">
			<a href="#" class="button" id="js-settings-save">Сохранить</a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->

<?php include_once './include_a/footer.php';