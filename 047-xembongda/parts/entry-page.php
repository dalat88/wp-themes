<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s242-envelope s242-folio s242-folio-doc">
    <?php echo s242_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s242-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s242_gap('Trang đang được biên soạn', S242_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
