<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s222-holder s222-document s222-document-doc">
    <?php echo s222_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s222-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s222_gap('Trang đang được biên soạn', S222_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
