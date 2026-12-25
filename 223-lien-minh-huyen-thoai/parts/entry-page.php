<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s182-holder s182-canvas s182-canvas-doc">
    <?php echo s182_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s182-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s182_gap('Trang đang được biên soạn', S182_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
