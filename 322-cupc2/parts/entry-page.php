<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s263-envelope s263-document s263-document-doc">
    <?php echo s263_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s263-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s263_gap('Trang đang được biên soạn', S263_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
