<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s172-shellbox s172-folio s172-folio-doc">
    <?php echo s172_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s172-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s172_gap('Trang đang được biên soạn', S172_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
