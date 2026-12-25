<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s213-outer s213-leaf s213-leaf-doc">
    <?php echo s213_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s213-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s213_gap('Trang đang được biên soạn', S213_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
