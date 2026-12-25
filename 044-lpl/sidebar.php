<?php
defined('ABSPATH') || exit;
?>
<aside class="s184-sidepart" aria-label="Cột phụ">
    <?php
    echo s184_section('Đọc tiếp', s184_post_grid(s184_posts(5, '', 1), 's184-articles-slim'));
    dynamic_sidebar('s184-sidepart');
    ?>
</aside>
