<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s129-container s129-sheetpage s129-sheetpage-doc">
    <?php echo s129_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s129-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s129_gap('Trang đang được biên soạn', S129_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
