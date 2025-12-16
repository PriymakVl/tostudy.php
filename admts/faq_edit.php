<?php
include_once './include_a/header.php';

if (! empty($_GET['act']) && $_GET['act'] == 'edit') {
	$action = 'edit';
	$button = 'Сохранить';
	$title = 'Редактирование вопроса';

	$sql = "SELECT 
				   `col_id`,
				   
				   `col_question_en`,
				   `col_question_es`,
				   `col_question_ua`,
				   `col_question_ru`,
				   `col_question_cn`,
				   
				   `col_answer_en`,
				   `col_answer_es`,
				   `col_answer_ua`,
				   `col_answer_ru`,
				   `col_answer_cn`
			  FROM 
				   `tbl_faq`
		     WHERE 
				   `col_id` = ". (int)$_GET['id'];
	$query = mysqli_query($link, $sql);
	mysqli_close($link);
	

	if (mysqli_num_rows($query) > 0) {
		$row = mysqli_fetch_assoc($query);
	}
	
} else {
	$action = 'add';
	$button = 'Добавить';
	$title = 'Новый вопрос';
}

?>

<div id="wrap-content" class="settings">
	<div class="header">
		<a href="./faq.php">
			<svg width="34" height="34" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" fill="#8A73E5">
				<path d="M500,10C229.4,10,10,229.4,10,500c0,270.6,219.4,490,490,490c270.6,0,490-219.4,490-490C990,229.4,770.6,10,500,10z M500,952.5C250.1,952.5,47.5,749.9,47.5,500C47.5,250.1,250.1,47.5,500,47.5c243.6,0,442.2,192.5,452.1,433.6H432.6l156.5-156.5c7.4-7.4,7.4-19.4,0-26.8c-7.4-7.4-19.4-7.4-26.8,0L373.8,486.3c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.2,0.2-0.3,0.3c-7.4,7.4-7.4,19.4,0,26.8l188.5,188.5c7.4,7.4,19.4,7.4,26.8,0c7.4-7.4,7.4-19.4,0-26.8L432,518.8h520.1C942.2,760,743.6,952.5,500,952.5z"/>
			</svg>
		</a>
    	<h1><?=$title?></h1>
    </div>
    <div class="content content-form fs-input fs-form">
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Вопрос</div>
				<div class="language en">en</div>
			</label>
			<input class="input__field" type="text" id="js-question-en" value="<?=$row['col_question_en'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Вопрос</div>
				<div class="language es">es</div>
			</label>
			<input class="input__field" type="text" id="js-question-es" value="<?=$row['col_question_es'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Вопрос</div>
				<div class="language ua">ua</div>
			</label>
			<input class="input__field" type="text" id="js-question-ua" value="<?=$row['col_question_ua'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Вопрос</div>
				<div class="language ru">ru</div>
			</label>
			<input class="input__field" type="text" id="js-question-ru" value="<?=$row['col_question_ru'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Вопрос</div>
				<div class="language cn">cn</div>
			</label>
			<input class="input__field" type="text" id="js-question-cn" value="<?=$row['col_question_cn'] ?? ''?>">
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Ответ</div>
				<div class="language en">en</div>
			</label>
			<div class="fs-editor" id="js-answer-en"><?=$row['col_answer_en'] ?? ''?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Ответ</div>
				<div class="language es">es</div>
			</label>
			<div class="fs-editor" id="js-answer-es"><?=$row['col_answer_es'] ?? ''?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Ответ</div>
				<div class="language ua">ua</div>
			</label>
			<div class="fs-editor" id="js-answer-ua"><?=$row['col_answer_ua'] ?? ''?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Ответ</div>
				<div class="language ru">ru</div>
			</label>
			<div class="fs-editor" id="js-answer-ru"><?=$row['col_answer_ru'] ?? ''?></div>
		</div>
		
		<div class="input">
			<label class="input__label input__label2">
				<div>Ответ</div>
				<div class="language cn">cn</div>
			</label>
			<div class="fs-editor" id="js-answer-cn"><?=$row['col_answer_cn'] ?? ''?></div>
		</div>

		<div class="action">
			<a href="#" class="button" id="js-faq" data-id="<?=$row['col_id'] ?? ''?>" data-action="<?=$action?>"><?=$button?></a>
		</div>

    </div> <!-- END class="content" -->
</div> <!-- END id="wrap-content" -->

<?php include_once './include_a/footer.php';