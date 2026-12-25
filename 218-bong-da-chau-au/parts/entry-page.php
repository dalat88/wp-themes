<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s147-envelope s147-document s147-document-doc">
    <?php echo s147_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s147-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s147_gap('Trang đang được biên soạn', S147_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
