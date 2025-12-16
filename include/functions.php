<?php
/* Суффикс слова
------------------------------------------------------- */
function suffixWords($n, $key, $output_n = true) {
	$words = array(
		'en' => array('school', 'schools', 'schools'),
		'es' => array('escuela', 'escuelas', 'escuelas'),
		'ua' => array('школа', 'школи', 'шкіл'),
		'ru' => array('школа', 'школы', 'школ')
	);
	$cases = array(2, 0, 1, 1, 1, 2);
	return (($output_n) ? $n .' ' : '') .$words[$key][($n % 100 > 4 && $n % 100 < 20) ? 2 : $cases[min($n % 10, 5)]];
}


/* Шаблон школы на главной
------------------------------------------------------- */
function templateSchoolHome($arr) {
	
	global $ini_file;
	
	return '<div class="item">
		<a href="'. $arr['col_url'] .'" class="wrap-img">
			<img src="img/schools/'. $arr['col_img_mini'] .'" alt="'. $arr['col_title'] .'">
		</a>
		<div class="container">
			<div>
				<h4><a href="'. $arr['col_url'] .'">'. $arr['col_title'] .'</a></h4>
				<p class="description">'. $arr['col_description'] .'</p>
			</div>
			<a href="'. $arr['col_url'] .'" class="btn3">'. $ini_file['schools']['btn'] .'</a>
		</div>
	</div>';
}


/* Шаблон школы на странице программ
------------------------------------------------------- */
function templateSchool($arr) {
	global $svg, $ini_file, $arr_currency;
	//минимальная цена за неделю
	$tmp = explode(':', $arr['col_price']);
	$price = end($tmp);
	
	return '<div class="item">
		<a href="'. $arr['col_url'] .'" class="wrap-img">
			<img src="img/schools/'. $arr['col_img_mini'] .'" alt="'. $arr['col_title'] .'">
		</a>
		<h4><a href="'. $arr['col_url'] .'">'. $arr['col_title'] .'</a></h4>
		<div class="location">
			'. $svg['location'] .' '. $arr['col_city_title'] .', '. $arr['col_country_title'] .'
		</div>
		<div class="wrap-price">
			<div class="price">'. $ini_file['schools']['from'] .' '. $price .' '. $arr_currency[$arr['col_currency']] .' / '. $ini_file['schools']['week'] .'</div>
			<a href="'. $arr['col_url'] .'" class="view">'. $ini_file['schools']['btn'] .'</a>
		</div>
	</div>';
}


/* Шаблон отзыва о сервисе на главной
------------------------------------------------------- */
function templateReviewHome($arr) {
	
	global $ini_file;
	
	return '<div class="item">
		<div class="container">
			<div class="avatar">'. mb_substr($arr['col_username'], 0, 1) .'</div>
			<div class="name">'. $arr['col_username'] .'</div>
			<time class="date js-date" data-locale="'. $ini_file['header']['locale'] .'">'. $arr['col_date'] .'</time>
			<div class="description">'. $arr['col_comment'] .'</div>
		</div>
	</div>';
}


/* Шаблон отзыва о сервисе на странице отзывов
------------------------------------------------------- */
function templateReview($arr) {
	
	global $ini_file;
	
	return '<div class="review">
		<div class="avatar">'. mb_substr($arr['col_username'], 0, 1) .'</div>
		<div class="name">'. $arr['col_username'] .'</div>
		<time class="date js-date" data-locale="'. $ini_file['header']['locale'] .'">'. $arr['col_date'] .'</time>
		<div class="description">'. $arr['col_comment'] .'</div>
	</div>';
}


/* Шаблон вопросов и ответов
------------------------------------------------------- */
function templateFAQ($arr) {
	return '<li class="item">
		<a href="#" class="question js-question" data-answer-id="#question-'. $arr['col_id'] .'">
			'. $arr['col_question'] .'				
			<span class="icon">
				<svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <g stroke="none" stroke-width="1px" fill="none" fill-rule="evenodd" stroke-linecap="square"><g transform="translate(1.000000, 1.000000)" stroke="#222222"> <path d="M0,11 L22,11"></path> <path d="M11,0 L11,22"></path></g></g></svg>
			</span>
		</a>
		<div class="answer js-answer" id="question-'. $arr['col_id'] .'">'. $arr['col_answer'] .'</div>
	</li>';
}


/* Шаблон партнера (с нами работают)
------------------------------------------------------- */
function templatePartner($arr) {
	return '<a href="'. $arr['col_link'] .'" class="item" target="_blank"><img src="img/partners/'. $arr['col_img'] .'" alt=""></a>';
}


/* Шаблон языка
------------------------------------------------------- */
function templateLanguage($arr) {
	
	global $ini_file;
	
	return '<a href="/countries.php?id='. $arr['col_id'] .'" class="item">
		<img src="/img/languages/'. $arr['col_img'] .'" alt="'. $arr['col_title'] .'">
		<h3>'. $arr['col_title'] .'</h3>
		<span class="school">'. suffixWords($arr['col_count_schools'], $ini_file['header']['locale'], true) .'</span>
	</a>';
}


/* Шаблон страны
------------------------------------------------------- */
function templateCountry($arr) {
	
	global $ini_file;
	
	return '<a href="/cities.php?id='. $arr['col_id'] .'" class="item">
		<img src="/img/countries/'. $arr['col_img'] .'" alt="'. $arr['col_title'] .'" class="country">
		<div class="container">
			<h3>'. $arr['col_title'] .'</h3>
			<span class="school">'. suffixWords($arr['col_count_schools'], $ini_file['header']['locale'], true) .'</span>
		</div>
		<span href="#" class="btn">'. $ini_file['countries']['btn'] .'</span>
	</a>';
}


/* Шаблон города
------------------------------------------------------- */
function templateCity($arr) {
	
	global $ini_file;
	
	return '<a href="/city.php?id='. $arr['col_id'] .'" class="item">
		<img src="/img/cities/'. $arr['col_img'] .'" alt="'. $arr['col_title'] .'" class="country">
		<div class="container">
			<h3>'. $arr['col_title'] .'</h3>
			<span class="school">'. suffixWords($arr['col_count_schools'], $ini_file['header']['locale'], true) .'</span>
		</div>
		<span href="#" class="btn">'. $ini_file['countries']['btn'] .'</span>
	</a>';
}


/* Шаблон курса
------------------------------------------------------- */
function templateCourse($arr) {
	return '<li class="item">
		<a href="#" class="question js-question" data-answer-id="#question-'. $arr['col_id'] .'">
			'. $arr['col_title'] .'				
			<span class="icon">
				<svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <g stroke="none" stroke-width="1px" fill="none" fill-rule="evenodd" stroke-linecap="square"><g transform="translate(1.000000, 1.000000)" stroke="#222222"> <path d="M0,11 L22,11"></path> <path d="M11,0 L11,22"></path></g></g></svg>
			</span>
		</a>
		<div class="answer js-answer" id="question-'. $arr['col_id'] .'">'. $arr['col_description'] .'</div>
	</li>';
}


/* Шаблон статьи
------------------------------------------------------- */
function templateArticle($arr) {
	return '<a href="#" class="articles-item js-open-news" data-id="'. $arr['col_id'] .'">
		<img src="img/articles/'. $arr['col_img'] .'" alt="'. $arr['col_title'] .'" title="'. $arr['col_title'] .'">
		<h2>'. $arr['col_title'] .'</h2>
	</a>';
}


/* Шаблон страны на странице "Полезная информация"
------------------------------------------------------- */
function templateInfoCountry($arr) {
	return '<a href="/info_countries.php?id='. $arr['col_id'] .'" class="country-item row2">
		<img src="/img/countries/flags/'. $arr['col_flag'] .'" alt="'. $arr['col_title'] .'" class="country-item-img">
		<h3 class="country-item-title">'. $arr['col_title'] .'</h3>
	</a>';
}


/* Шаблон статьи
------------------------------------------------------- */
function templateInfoArticle($arr) {
	return '<li class="info-articles-item"><a href="#" class="js-open-info-article" data-id="'. $arr['col_id'] .'">'. $arr['col_title'] .'</a></li>';
}


/* Шаблон письма
------------------------------------------------------- */
function templateMail($body) {
	
	if(mb_substr(PHP_OS, 0, 3) == "WIN") {
		$n = "\r\n";
	} else {
		$n = "\n";
	}

	$message = "<html>". $n;
	$message .= "<head></head>". $n;
	$message .= "<body>". $n;
	$message .= $body;
	$message .= "</body>". $n; 
	$message .= "</html>";
	
	return $message;
}


class Mail {

  private $from;
  private $from_name = "";
  private $type = "text/html";
  private $encoding = "utf-8";
  private $notify = false;

  /* Конструктор принимающий обратный e-mail адрес */
  public function __construct($from) {
    $this->from = $from;
  }

  /* Изменение обратного e-mail адреса */
  public function setFrom($from) {
    $this->from = $from;
  }

  /* Изменение имени в обратном адресе */
  public function setFromName($from_name) {
    $this->from_name = $from_name;
  }

  /* Изменение типа содержимого письма */
  public function setType($type) {
    $this->type = $type;
  }

  /* Нужно ли запрашивать подтверждение письма */
  public function setNotify($notify) {
    $this->notify = $notify;
  }

  /* Изменение кодировки письма */
  public function setEncoding($encoding) {
    $this->encoding = $encoding;
  }

  /* Метод отправки письма */
  public function send($to, $subject, $message) {
    $from = "=?utf-8?B?".base64_encode($this->from_name)."?="." <".$this->from.">"; // Кодируем обратный адрес (во избежание проблем с кодировкой)
    $headers = "From: ".$from."\r\nReply-To: ".$from."\r\nContent-type: ".$this->type."; charset=".$this->encoding."\r\n"; // Устанавливаем необходимые заголовки письма
    if ($this->notify) $headers .= "Disposition-Notification-To: ".$this->from."\r\n"; // Добавляем запрос подтверждения получения письма, если требуется
    $subject = "=?utf-8?B?".base64_encode($subject)."?="; // Кодируем тему (во избежание проблем с кодировкой)
    return mail($to, $subject, $message, $headers); // Отправляем письмо и возвращаем результат
  }

}

