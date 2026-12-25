<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s251-container s251-sheetpage s251-sheetpage-doc">
    <?php echo s251_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s251-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s251_gap('Trang đang được biên soạn', S251_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
