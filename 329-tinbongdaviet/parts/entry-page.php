<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s256-holder s256-leaf s256-leaf-doc">
    <?php echo s256_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s256-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s256_gap('Trang đang được biên soạn', S256_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
