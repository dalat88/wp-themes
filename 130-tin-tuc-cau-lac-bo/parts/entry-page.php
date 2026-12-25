<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s148-outer s148-document s148-document-doc">
    <?php echo s148_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s148-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s148_gap('Trang đang được biên soạn', S148_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
