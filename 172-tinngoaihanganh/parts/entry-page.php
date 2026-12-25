<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s255-container s255-sheetpage s255-sheetpage-doc">
    <?php echo s255_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s255-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s255_gap('Trang đang được biên soạn', S255_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
