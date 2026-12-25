<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s146-container s146-document s146-document-doc">
    <?php echo s146_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s146-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s146_gap('Trang đang được biên soạn', S146_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
