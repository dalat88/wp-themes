<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s111-casing s111-document s111-document-doc">
    <?php echo s111_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s111-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s111_gap('Trang đang được biên soạn', S111_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
