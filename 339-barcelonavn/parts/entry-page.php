<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s277-holder s277-sheetpage s277-sheetpage-doc">
    <?php echo s277_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s277-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s277_gap('Trang đang được biên soạn', S277_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
