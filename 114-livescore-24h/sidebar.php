<?php
defined('ABSPATH') || exit;
?>
<aside class="s106-wing" aria-label="Cột phụ">
    <?php
    echo s106_section('Đọc tiếp', s106_post_grid(s106_posts(5, '', 1), 's106-writings-slim'));
    dynamic_sidebar('s106-wing');
    ?>
</aside>
