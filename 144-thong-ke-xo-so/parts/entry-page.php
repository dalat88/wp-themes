<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s157-container s157-leaf s157-leaf-doc">
    <?php echo s157_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s157-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s157_gap('Trang đang được biên soạn', S157_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
