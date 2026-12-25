<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s151-shellbox s151-sheetpage s151-sheetpage-doc">
    <?php echo s151_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s151-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s151_gap('Trang đang được biên soạn', S151_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
