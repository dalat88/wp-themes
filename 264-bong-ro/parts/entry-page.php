<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s171-outer s171-folio s171-folio-doc">
    <?php echo s171_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s171-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s171_gap('Trang đang được biên soạn', S171_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
