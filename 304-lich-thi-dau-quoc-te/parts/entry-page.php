<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s114-envelope s114-leaf s114-leaf-doc">
    <?php echo s114_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s114-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s114_gap('Trang đang được biên soạn', S114_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
