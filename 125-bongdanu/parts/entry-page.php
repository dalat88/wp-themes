<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s297-shellbox s297-document s297-document-doc">
    <?php echo s297_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s297-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s297_gap('Trang đang được biên soạn', S297_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
