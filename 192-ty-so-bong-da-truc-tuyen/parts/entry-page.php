<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s102-envelope s102-document s102-document-doc">
    <?php echo s102_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s102-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s102_gap('Trang đang được biên soạn', S102_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
