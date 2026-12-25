<?php
defined('ABSPATH') || exit;
?>
<aside class="s117-wing" aria-label="Cột phụ">
    <?php
    echo s117_section('Đọc tiếp', s117_post_grid(s117_posts(5, '', 1), 's117-writings-slim'));
    dynamic_sidebar('s117-wing');
    ?>
</aside>
