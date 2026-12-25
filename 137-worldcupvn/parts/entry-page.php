<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s268-casing s268-document s268-document-doc">
    <?php echo s268_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s268-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s268_gap('Trang đang được biên soạn', S268_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
