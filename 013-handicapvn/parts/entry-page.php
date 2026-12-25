<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s224-container s224-sheetpage s224-sheetpage-doc">
    <?php echo s224_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s224-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s224_gap('Trang đang được biên soạn', S224_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
