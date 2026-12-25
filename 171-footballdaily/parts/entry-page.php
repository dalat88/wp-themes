<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s260-holder s260-document s260-document-doc">
    <?php echo s260_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s260-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s260_gap('Trang đang được biên soạn', S260_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
