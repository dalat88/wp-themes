<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s162-holder s162-view s162-view-doc">
    <?php echo s162_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s162-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s162_gap('Trang đang được biên soạn', S162_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
