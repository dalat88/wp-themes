<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s130-holder s130-sheetpage s130-sheetpage-doc">
    <?php echo s130_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s130-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s130_gap('Trang đang được biên soạn', S130_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
