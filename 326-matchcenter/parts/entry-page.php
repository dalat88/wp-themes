<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s210-outer s210-sheetpage s210-sheetpage-doc">
    <?php echo s210_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s210-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s210_gap('Trang đang được biên soạn', S210_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
