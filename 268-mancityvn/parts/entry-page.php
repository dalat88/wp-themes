<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s274-holder s274-canvas s274-canvas-doc">
    <?php echo s274_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s274-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s274_gap('Trang đang được biên soạn', S274_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
