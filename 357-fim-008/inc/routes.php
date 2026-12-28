<?php defined('ABSPATH')||exit;
add_action('template_redirect',function(){
 if(is_admin()||wp_doing_ajax()||is_feed()||is_preview())return;
 if(defined('FIM_TC_ID')||is_front_page()||is_home()||isset($_GET['id'])||isset($_GET['category'])||in_array(basename(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)),['sitemap.xml','robots.txt'],true)){
 status_header(200);nocache_headers();require dirname(__DIR__).'/templates/home.php';exit;
 }
},-10001);
