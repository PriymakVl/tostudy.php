<?php
function pagination($page, $total, $prefix = '') {
	$html = ''; //шаблон постраничной навигации
	$show_more = false;

	//если нужны стрелки назад
	if ($page != 1) {
		$prev = '<a class="js-page'. $prefix .'" data-page="'. ($page - 1) .'" href="#">
			<svg width="9" height="16" viewBox="0 0 9 16" fill="#6041D9" xmlns="http://www.w3.org/2000/svg">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M2.42697 8L8.69663 1.7C9.10112 1.3 9.10112 0.7 8.69663 0.3C8.29213 -0.1 7.68539 -0.1 7.2809 0.3L0.303371 7.3C-0.101124 7.7 -0.101124 8.3 0.303371 8.7L7.2809 15.7C7.48314 15.9 7.68539 16 7.98876 16C8.29213 16 8.49438 15.9 8.69663 15.7C9.10112 15.3 9.10112 14.7 8.69663 14.3L2.42697 8Z"/>
			</svg>
		</a>';
	}

	//если нужны стрелки вперед
	if ($page != $total) { 
		$next = '<a class="js-page'. $prefix .'" data-page="'. ($page + 1) .'" href="#">
			<svg width="9" height="16" viewBox="0 0 9 16" fill="#6041D9" xmlns="http://www.w3.org/2000/svg">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M6.57303 8L0.303372 14.3C-0.101123 14.7 -0.101123 15.3 0.303371 15.7C0.707866 16.1 1.31461 16.1 1.7191 15.7L8.69663 8.7C9.10112 8.3 9.10112 7.7 8.69663 7.3L1.7191 0.3C1.51686 0.0999997 1.31461 -6.71878e-07 1.01124 -6.984e-07C0.707867 -7.24921e-07 0.50562 0.0999996 0.303373 0.299999C-0.101122 0.699999 -0.101122 1.3 0.303373 1.7L6.57303 8Z"/>
			</svg>
		</a>';
		
		$show_more = true;
	}

	//три ближайших страницы с обоих краев, если они существуют
	if ($page - 3 > 0) $left3 = '<a class="js-page'. $prefix .' more-page" data-page="'. ($page - 3) .'" href="#">'. ($page - 3) .'</a>';
	if ($page - 2 > 0) $left2 = '<a class="js-page'. $prefix .' more-page" data-page="'. ($page - 2) .'" href="#">'. ($page - 2) .'</a>';
	if ($page - 1 > 0) $left1 = '<a class="js-page'. $prefix .'" data-page="'. ($page - 1) .'" href="#">'. ($page - 1) .'</a>';
	if ($page + 3 <= $total) $right3 = '<a class="js-page'. $prefix .' more-page" data-page="'. ($page + 3) .'" href="#">'. ($page + 3) .'</a>';
	if ($page + 2 <= $total) $right2 = '<a class="js-page'. $prefix .' more-page" data-page="'. ($page + 2) .'" href="#">'. ($page + 2) .'</a>';
	if ($page + 1 <= $total) $right1 = '<a class="js-page'. $prefix .'" data-page="'. ($page + 1) .'" href="#">'. ($page + 1) .'</a>';

	$active = '<span class="active">'. $page .'</span>'; //активная страница

	// вывод меню если страниц больше одной
	if ($total > 1) {
		$html .= '<div class="pagination">';
		$html .= $prev ?? '';
		$html .= $left3 ?? '';
		$html .= $left2 ?? '';
		$html .= $left1 ?? '';
		$html .= $active ?? '';
		$html .= $right1 ?? '';
		$html .= $right2 ?? '';
		$html .= $right3 ?? '';
		$html .= $next ?? '';
		$html .= '</div>';
		$html .= '<div class="number-page">Страница '. $page .' из '. $total .'</div>';
	}
	
	return array($html, $show_more);
}