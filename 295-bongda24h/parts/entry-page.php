<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s203-holder s203-leaf s203-leaf-doc">
    <?php echo s203_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s203-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s203_gap('Trang đang được biên soạn', S203_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
