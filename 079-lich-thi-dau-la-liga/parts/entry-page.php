<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s117-container s117-document s117-document-doc">
    <?php echo s117_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s117-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s117_gap('Trang đang được biên soạn', S117_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
