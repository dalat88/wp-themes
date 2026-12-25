<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s239-casing s239-view s239-view-doc">
    <?php echo s239_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s239-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s239_gap('Trang đang được biên soạn', S239_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
