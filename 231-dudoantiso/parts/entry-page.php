<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s232-envelope s232-sheetpage s232-sheetpage-doc">
    <?php echo s232_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s232-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s232_gap('Trang đang được biên soạn', S232_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
