<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s177-holder s177-view s177-view-doc">
    <?php echo s177_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s177-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s177_gap('Trang đang được biên soạn', S177_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
