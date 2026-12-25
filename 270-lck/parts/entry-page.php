<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s183-holder s183-leaf s183-leaf-doc">
    <?php echo s183_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s183-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s183_gap('Trang đang được biên soạn', S183_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
