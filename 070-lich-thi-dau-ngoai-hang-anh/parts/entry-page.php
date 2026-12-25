<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s115-envelope s115-folio s115-folio-doc">
    <?php echo s115_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s115-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s115_gap('Trang đang được biên soạn', S115_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
