<?php
defined('ABSPATH') || exit;
?>
<aside class="s197-sidepart" aria-label="Cột phụ">
    <?php
    echo s197_section('Đọc tiếp', s197_post_grid(s197_posts(5, '', 1), 's197-writings-slim'));
    dynamic_sidebar('s197-sidepart');
    ?>
</aside>
