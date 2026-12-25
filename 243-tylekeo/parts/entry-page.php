<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s223-holder s223-leaf s223-leaf-doc">
    <?php echo s223_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s223-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s223_gap('Trang đang được biên soạn', S223_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
