<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s170-outer s170-view s170-view-doc">
    <?php echo s170_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s170-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s170_gap('Trang đang được biên soạn', S170_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
