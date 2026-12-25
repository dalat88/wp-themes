<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s185-casing s185-sheetpage s185-sheetpage-doc">
    <?php echo s185_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s185-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s185_gap('Trang đang được biên soạn', S185_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
