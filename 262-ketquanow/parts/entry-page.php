<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s205-holder s205-leaf s205-leaf-doc">
    <?php echo s205_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s205-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s205_gap('Trang đang được biên soạn', S205_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
