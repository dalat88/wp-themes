<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s198-casing s198-sheetpage s198-sheetpage-doc">
    <?php echo s198_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s198-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s198_gap('Trang đang được biên soạn', S198_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
