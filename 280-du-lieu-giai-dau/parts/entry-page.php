<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s194-holder s194-canvas s194-canvas-doc">
    <?php echo s194_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s194-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s194_gap('Trang đang được biên soạn', S194_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
