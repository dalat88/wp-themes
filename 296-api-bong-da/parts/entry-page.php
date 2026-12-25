<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s192-envelope s192-document s192-document-doc">
    <?php echo s192_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s192-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s192_gap('Trang đang được biên soạn', S192_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
