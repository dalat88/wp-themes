<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s250-container s250-sheetpage s250-sheetpage-doc">
    <?php echo s250_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s250-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s250_gap('Trang đang được biên soạn', S250_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
