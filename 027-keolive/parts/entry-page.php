<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s227-holder s227-document s227-document-doc">
    <?php echo s227_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s227-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s227_gap('Trang đang được biên soạn', S227_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
