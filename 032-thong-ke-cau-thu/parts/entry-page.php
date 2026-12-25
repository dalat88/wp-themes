<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s127-envelope s127-folio s127-folio-doc">
    <?php echo s127_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s127-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s127_gap('Trang đang được biên soạn', S127_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
