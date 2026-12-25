<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s140-outer s140-document s140-document-doc">
    <?php echo s140_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s140-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s140_gap('Trang đang được biên soạn', S140_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
