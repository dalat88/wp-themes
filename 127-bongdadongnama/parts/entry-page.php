<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s295-casing s295-sheetpage s295-sheetpage-doc">
    <?php echo s295_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s295-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s295_gap('Trang đang được biên soạn', S295_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
