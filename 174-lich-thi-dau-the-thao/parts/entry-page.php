<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s197-shellbox s197-document s197-document-doc">
    <?php echo s197_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s197-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s197_gap('Trang đang được biên soạn', S197_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
