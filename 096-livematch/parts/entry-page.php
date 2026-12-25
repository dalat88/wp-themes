<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s206-outer s206-sheetpage s206-sheetpage-doc">
    <?php echo s206_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s206-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s206_gap('Trang đang được biên soạn', S206_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
