<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s215-holder s215-leaf s215-leaf-doc">
    <?php echo s215_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s215-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s215_gap('Trang đang được biên soạn', S215_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
