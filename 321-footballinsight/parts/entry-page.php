<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s240-outer s240-document s240-document-doc">
    <?php echo s240_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s240-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s240_gap('Trang đang được biên soạn', S240_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
