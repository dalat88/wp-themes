<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s282-holder s282-sheetpage s282-sheetpage-doc">
    <?php echo s282_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s282-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s282_gap('Trang đang được biên soạn', S282_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
