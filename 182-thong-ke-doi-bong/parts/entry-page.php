<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s128-outer s128-sheetpage s128-sheetpage-doc">
    <?php echo s128_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s128-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s128_gap('Trang đang được biên soạn', S128_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
