<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s189-outer s189-document s189-document-doc">
    <?php echo s189_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s189-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s189_gap('Trang đang được biên soạn', S189_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
