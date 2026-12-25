<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s137-container s137-sheetpage s137-sheetpage-doc">
    <?php echo s137_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s137-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s137_gap('Trang đang được biên soạn', S137_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
