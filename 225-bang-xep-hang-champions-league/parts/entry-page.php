<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s123-holder s123-sheetpage s123-sheetpage-doc">
    <?php echo s123_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s123-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s123_gap('Trang đang được biên soạn', S123_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
