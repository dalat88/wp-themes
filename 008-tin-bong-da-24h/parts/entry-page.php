<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s141-outer s141-document s141-document-doc">
    <?php echo s141_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s141-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s141_gap('Trang đang được biên soạn', S141_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
