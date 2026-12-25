<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s246-envelope s246-leaf s246-leaf-doc">
    <?php echo s246_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s246-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s246_gap('Trang đang được biên soạn', S246_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
