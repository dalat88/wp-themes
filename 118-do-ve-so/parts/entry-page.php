<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s169-casing s169-leaf s169-leaf-doc">
    <?php echo s169_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s169-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s169_gap('Trang đang được biên soạn', S169_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
