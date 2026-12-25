<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s122-outer s122-sheetpage s122-sheetpage-doc">
    <?php echo s122_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s122-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s122_gap('Trang đang được biên soạn', S122_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
