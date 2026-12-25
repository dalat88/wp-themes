<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s216-holder s216-canvas s216-canvas-doc">
    <?php echo s216_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s216-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s216_gap('Trang đang được biên soạn', S216_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
