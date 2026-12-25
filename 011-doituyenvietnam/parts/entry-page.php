<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s292-envelope s292-sheetpage s292-sheetpage-doc">
    <?php echo s292_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s292-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s292_gap('Trang đang được biên soạn', S292_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
