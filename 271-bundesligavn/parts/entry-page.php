<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s266-shellbox s266-document s266-document-doc">
    <?php echo s266_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s266-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s266_gap('Trang đang được biên soạn', S266_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
