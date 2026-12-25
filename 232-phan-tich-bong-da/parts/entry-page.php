<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s133-outer s133-document s133-document-doc">
    <?php echo s133_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s133-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s133_gap('Trang đang được biên soạn', S133_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
