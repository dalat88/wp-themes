<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s132-envelope s132-sheetpage s132-sheetpage-doc">
    <?php echo s132_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s132-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s132_gap('Trang đang được biên soạn', S132_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
