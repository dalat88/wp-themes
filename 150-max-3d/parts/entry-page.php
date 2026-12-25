<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s164-shellbox s164-view s164-view-doc">
    <?php echo s164_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s164-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s164_gap('Trang đang được biên soạn', S164_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
