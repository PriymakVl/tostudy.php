<?php
$date = date("Y-m-d");
$time = date("H:i:s");
$datetime = $date ."T". $time ."+01:00";
$sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
$sitemap .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/about.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/schools.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/info.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/news.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/insurance.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/how_to_order.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/reviews.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "<url>";
$sitemap .= "<loc>https://tostudy.pro/contacts.php</loc>";
$sitemap .= "<lastmod>". $datetime ."</lastmod>";
$sitemap .= "<priority>1.0</priority>";
$sitemap .= "</url>";

$sitemap .= "</urlset>";

//=====ФАЙЛ=====
//В переменную $file помещается имя создаваемого файла, в нашем случае Sitemap.
$file = "sitemap.xml";
//Далее создается файл Sitemap, если файл существует, он затирается.
$fp = fopen($file, "w"); 
//В созданный файл помещается содержимое подготовленное ранее
fwrite($fp, $sitemap);
//Закрытие файла. 
fclose($fp);