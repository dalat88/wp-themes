<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s153-casing s153-view s153-view-doc">
    <?php echo s153_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s153-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s153_gap('Trang đang được biên soạn', S153_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
