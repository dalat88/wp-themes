<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s237-outer s237-document s237-document-doc">
    <?php echo s237_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s237-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s237_gap('Trang đang được biên soạn', S237_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
