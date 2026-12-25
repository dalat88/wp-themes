<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s120-holder s120-document s120-document-doc">
    <?php echo s120_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s120-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s120_gap('Trang đang được biên soạn', S120_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
