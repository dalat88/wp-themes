<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s209-holder s209-leaf s209-leaf-doc">
    <?php echo s209_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s209-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s209_gap('Trang đang được biên soạn', S209_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
