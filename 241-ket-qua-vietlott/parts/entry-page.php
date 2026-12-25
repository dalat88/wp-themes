<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s167-shellbox s167-leaf s167-leaf-doc">
    <?php echo s167_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s167-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s167_gap('Trang đang được biên soạn', S167_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
