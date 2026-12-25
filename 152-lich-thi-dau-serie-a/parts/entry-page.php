<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s118-envelope s118-sheetpage s118-sheetpage-doc">
    <?php echo s118_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s118-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s118_gap('Trang đang được biên soạn', S118_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
