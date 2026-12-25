<?php
defined('ABSPATH') || exit;
?>
<aside class="s107-wing" aria-label="Cột phụ">
    <?php
    echo s107_section('Đọc tiếp', s107_post_grid(s107_posts(5, '', 1), 's107-writings-slim'));
    dynamic_sidebar('s107-wing');
    ?>
</aside>
