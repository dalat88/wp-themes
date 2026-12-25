<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s293-outer s293-view s293-view-doc">
    <?php echo s293_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s293-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s293_gap('Trang đang được biên soạn', S293_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
