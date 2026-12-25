<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s193-holder s193-document s193-document-doc">
    <?php echo s193_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s193-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s193_gap('Trang đang được biên soạn', S193_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
