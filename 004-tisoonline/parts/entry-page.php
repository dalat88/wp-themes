<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s208-casing s208-sheetpage s208-sheetpage-doc">
    <?php echo s208_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s208-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s208_gap('Trang đang được biên soạn', S208_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
