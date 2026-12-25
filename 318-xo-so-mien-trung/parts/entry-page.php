<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s155-holder s155-sheetpage s155-sheetpage-doc">
    <?php echo s155_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s155-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s155_gap('Trang đang được biên soạn', S155_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
