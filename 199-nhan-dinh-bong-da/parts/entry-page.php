<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s131-container s131-sheetpage s131-sheetpage-doc">
    <?php echo s131_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s131-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s131_gap('Trang đang được biên soạn', S131_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
