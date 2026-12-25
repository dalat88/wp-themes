<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s109-holder s109-leaf s109-leaf-doc">
    <?php echo s109_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s109-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s109_gap('Trang đang được biên soạn', S109_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
