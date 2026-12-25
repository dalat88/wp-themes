<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s165-container s165-sheetpage s165-sheetpage-doc">
    <?php echo s165_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s165-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s165_gap('Trang đang được biên soạn', S165_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
