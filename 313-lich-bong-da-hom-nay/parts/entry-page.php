<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s112-outer s112-leaf s112-leaf-doc">
    <?php echo s112_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s112-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s112_gap('Trang đang được biên soạn', S112_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
