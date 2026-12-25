<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s283-envelope s283-folio s283-folio-doc">
    <?php echo s283_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s283-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s283_gap('Trang đang được biên soạn', S283_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
