<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('custom-logo');});
add_action('customize_register',function($admin){
 $admin->add_section('fim_brand',['title'=>'FIM · Nhận diện','priority'=>28]);
 foreach(['fim_name'=>'Tên website','fim_logo'=>'URL logo','fim_icon'=>'URL favicon'] as $key=>$label){
 $admin->add_setting($key,['default'=>$key==='fim_name'?'FIM':'','sanitize_callback'=>$key==='fim_name'?'sanitize_text_field':'esc_url_raw','capability'=>'edit_theme_options']);
 $admin->add_control($key,['section'=>'fim_brand','label'=>$label,'type'=>$key==='fim_name'?'text':'url']);
 }
});
