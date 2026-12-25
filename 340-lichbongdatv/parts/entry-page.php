<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s219-holder s219-sheetpage s219-sheetpage-doc">
    <?php echo s219_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s219-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s219_gap('Trang đang được biên soạn', S219_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
