<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s290-holder s290-leaf s290-leaf-doc">
    <?php echo s290_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s290-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s290_gap('Trang đang được biên soạn', S290_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
