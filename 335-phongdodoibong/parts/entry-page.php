<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s289-container s289-leaf s289-leaf-doc">
    <?php echo s289_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s289-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s289_gap('Trang đang được biên soạn', S289_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
