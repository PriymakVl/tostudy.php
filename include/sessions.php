<?php
ini_set('session.gc_maxlifetime', 2629743);
ini_set('session.cookie_lifetime', 2629743);
ini_set('session.save_path', $_SERVER['DOCUMENT_ROOT'] .'/sessions');
session_start();

if (! isset($_SESSION['locale'])) {
	$_SESSION['locale'] = 'ru';
}

// для отладки кода

function debug($array = false, $exit = true) 
{
    echo '<br><span style="color: red;">start script</span><br>';
    if(is_array($array) || is_object($array)) {
         echo '<pre>'.print_r($array, true).'</pre>';    
    }
    else var_dump($array);
    echo '<br><span style="color: red;">end script</span><br>';
    if ($exit) exit();    
}