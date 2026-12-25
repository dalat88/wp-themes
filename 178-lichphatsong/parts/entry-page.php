<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s247-outer s247-document s247-document-doc">
    <?php echo s247_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s247-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s247_gap('Trang đang được biên soạn', S247_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
