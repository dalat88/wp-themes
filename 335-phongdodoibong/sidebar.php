<?php
defined('ABSPATH') || exit;
?>
<aside class="s289-sidepart" aria-label="Cột phụ">
    <?php
    echo s289_section('Đọc tiếp', s289_post_grid(s289_posts(5, '', 1), 's289-articles-slim'));
    dynamic_sidebar('s289-sidepart');
    ?>
</aside>
