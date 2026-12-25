<?php
defined('ABSPATH') || exit;
?>
<aside class="s164-sidepart" aria-label="Cột phụ">
    <?php
    echo s164_section('Đọc tiếp', s164_post_grid(s164_posts(5, '', 1), 's164-articles-slim'));
    dynamic_sidebar('s164-sidepart');
    ?>
</aside>
