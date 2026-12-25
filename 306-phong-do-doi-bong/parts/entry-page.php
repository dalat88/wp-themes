<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s138-container s138-document s138-document-doc">
    <?php echo s138_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s138-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s138_gap('Trang đang được biên soạn', S138_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
