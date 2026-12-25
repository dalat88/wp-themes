<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s212-casing s212-sheetpage s212-sheetpage-doc">
    <?php echo s212_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s212-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s212_gap('Trang đang được biên soạn', S212_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
