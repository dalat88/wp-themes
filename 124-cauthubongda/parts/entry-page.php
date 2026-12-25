<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s284-holder s284-canvas s284-canvas-doc">
    <?php echo s284_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s284-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s284_gap('Trang đang được biên soạn', S284_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
