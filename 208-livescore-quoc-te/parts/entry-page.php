<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s108-envelope s108-document s108-document-doc">
    <?php echo s108_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s108-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s108_gap('Trang đang được biên soạn', S108_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
