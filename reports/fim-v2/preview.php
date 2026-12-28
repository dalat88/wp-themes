<?php
defined('TC')||exit;
if(is_main_site() && isset($_GET['fim_theme']) && ($_SERVER['REQUEST_METHOD']??'')==='GET' && parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)==='/'){
 $n=$_GET['fim_theme'];
 $items=json_decode(file_get_contents(TC.'/fim-registry.json'),true);
 if(!is_string($n)||!preg_match('/^3(5[1-9]|6[0-2])$/D',$n)||empty($items[$n])){status_header(404);exit;}
 $selected=$items[$n]['slug'];
 if(!preg_match('/^3\d\d-fim-0\d\d$/D',$selected)||!is_file(WP_CONTENT_DIR.'/themes/'.$selected.'/inc/api.php')){status_header(404);exit;}
 define('FIM_TC_ID',$n);
 add_filter('pre_option_template',static fn()=>'generatepress');
 add_filter('pre_option_stylesheet',static fn()=>$selected);
 header('X-FIM-Preview: '.$selected);
}
