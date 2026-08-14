<?php
function renderView(string $file, array $datas){
    extract($datas);
    require_once dirname(__DIR__)."/views/$file.html.php";
    
}