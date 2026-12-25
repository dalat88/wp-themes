<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s270-holder s270-leaf s270-leaf-doc">
    <?php echo s270_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s270-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s270_gap('Trang đang được biên soạn', S270_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
