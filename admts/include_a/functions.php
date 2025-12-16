<?php
//формат дати
function formatDate($date, $time) {
	
	if ($date == '0000-00-00 00:00:00') {
		return '';
	}
	
	if ($date == '') {
		$d = new DateTime();
	} else {
		$d = new DateTime($date);
	}
	
	$j = $d->format("j"); //день
	$n = $d->format("n"); //месяц
	$y = $d->format("Y"); //год
	$h = $d->format("H"); //час
	$i = $d->format("i"); //минуты
	$months = array('января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
					'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря');
		
	if ($time) {
		return $j .' '. $months[$n-1] .' в '. $h .':'. $i;
	} else {
		return $j .' '. $months[$n-1] .' '. $y;
	}
}


/* Шаблон оценки товара
------------------------------------------------------- */
function templateRating($r) {
	
	$i = 1;
	$rating = '';
	
	while ($i <= 5) {
		
		$class = $r >= $i ? 'filling' : '';
		
		$rating .= '<svg class="'. $class .'" width="14" height="13" viewBox="0 0 14 13" xmlns="http://www.w3.org/2000/svg">
			<path fill-rule="evenodd" clip-rule="evenodd" d="M13.9347 4.85333C13.7569 4.24667 13.1347 3.81333 12.5125 3.72667L9.75692 3.38L8.60138 0.953333C8.24583 0.346667 7.62361 0 7.00139 0C6.29029 0 5.66807 0.346667 5.40141 0.953333L4.24586 3.38L1.49033 3.72667C0.868117 3.81333 0.245901 4.24667 0.0681244 4.85333C-0.109652 5.46 0.0681245 6.15333 0.512565 6.58667L2.4681 8.40667L1.93477 11.0067C1.84589 11.6133 2.11255 12.3067 2.64588 12.6533C3.00143 12.9133 3.35698 13 3.71253 13C3.9792 13 4.24586 12.9133 4.51253 12.8267L6.91251 11.5267L9.31248 12.8267C9.57915 13 9.84581 13 10.1125 13C10.468 13 10.8236 12.9133 11.1791 12.6533C11.7125 12.3067 11.9791 11.6133 11.8902 11.0067L11.3569 8.40667L13.3124 6.58667C13.9347 6.15333 14.1124 5.46 13.9347 4.85333ZM9.57915 7.8L10.2903 11.3533L7.00139 9.62L3.71253 11.3533L4.42364 7.8L1.757 5.37333L5.40141 4.94L7.00139 1.73333L8.60138 4.94L12.2458 5.37333L9.57915 7.8Z"/>
		</svg>';
		
		$i ++;
	}
	
	return '<span class="rating">'. $rating .'</span>';
}


function selectOptions($arr) {
	$html = '';
	
	while ($value = current($arr)) {	
		$html .= '<a href="#" class="js-option" data-value="'. key($arr) .'">'. $value .'</a>';
		next($arr);
	}
	return $html;
}


function selectOptions2($arr) {
	
	global $row;
	
	$html = '';
	
	while ($value = current($arr)) {
		
		$class = (strpos($row['col_interior'], $value) !== false) ? 'selected' : '';
		
		$html .= '<a href="#" class="'. $class .' js-option2" data-value="'. key($arr) .'">
			<span class="checkbox">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000">
				<path d="M380.6,990c-30.5,0-59.3-14.2-77.8-38.7L52.6,620.8c-32.6-42.9-24.1-104,18.9-136.6c43.1-32.7,104.2-24.1,136.7,18.9l164.6,217.3L786.7,55.9c28.5-45.6,88.7-59.6,134.5-31.2c45.7,28.4,59.8,88.6,31.2,134.4L463.4,943.9c-16.9,27.4-46.3,44.5-78.4,45.9C383.5,990,382.1,990,380.6,990L380.6,990z"/>
				</svg>
			</span>
			<span class="label">'. $value .'</span>
		</a>';
		next($arr);
	}
	return $html;
}


/* Шаблон полей стоимости курса
------------------------------------------------------- */
function templateFields($value) {
	
	$part = explode(':', $value);
	
	return '<div class="input-group js-group" id="js-group'. $part[2] .'" data-value="'. $part[2] .'">
		<input class="input__field js-weeks" type="text" value="'. $part[0] .'" placeholder="Недель">
		<input class="input__field js-price" type="text" value="'. $part[1] .'" placeholder="Цена за неделю">
		<a href="#" class="icon2 js-price-del" data-value="'. $part[2] .'">
			<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><path d="M990,213.3H826.7v714.5c0,22.6-18.3,40.9-40.9,40.9H214.2c-22.5,0-40.9-18.3-40.9-40.9V213.3H10v-39.1h285.8V72.1c0-22.6,18.3-40.8,40.9-40.8h326.6c22.5,0,40.9,18.3,40.9,40.8v102.1H990V213.3z M664.3,92c0-11.3-9.1-20.4-20.4-20.4H357.1c-11.3,0-20.4,9.1-20.4,20.4v82.2h327.6V92z M785.8,213.3H214.2v694.1c0,11.3,9.1,20.4,20.4,20.4h530.9c11.2,0,20.4-9.1,20.4-20.4V213.3z M581.7,376.6h40.8v387.9h-40.8V376.6z M377.5,376.6h40.8v387.9h-40.8V376.6z"></path></svg>
		</a>
	</div>';
}