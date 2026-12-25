<?php
defined('ABSPATH') || exit;
?>
<aside class="s213-wing" aria-label="Cột phụ">
    <?php
    echo s213_section('Đọc tiếp', s213_post_grid(s213_posts(5, '', 1), 's213-writings-slim'));
    dynamic_sidebar('s213-wing');
    ?>
</aside>
