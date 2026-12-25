<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s214-holder s214-sheetpage s214-sheetpage-doc">
    <?php echo s214_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s214-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s214_gap('Trang đang được biên soạn', S214_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
