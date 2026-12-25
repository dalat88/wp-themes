<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s190-holder s190-sheetpage s190-sheetpage-doc">
    <?php echo s190_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s190-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s190_gap('Trang đang được biên soạn', S190_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
