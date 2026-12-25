<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s187-holder s187-sheetpage s187-sheetpage-doc">
    <?php echo s187_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s187-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s187_gap('Trang đang được biên soạn', S187_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
