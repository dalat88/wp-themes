<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s161-container s161-leaf s161-leaf-doc">
    <?php echo s161_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s161-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s161_gap('Trang đang được biên soạn', S161_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
