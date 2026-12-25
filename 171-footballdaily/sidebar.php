<?php
defined('ABSPATH') || exit;
?>
<aside class="s260-sidepart" aria-label="Cột phụ">
    <?php
    echo s260_section('Đọc tiếp', s260_post_grid(s260_posts(5, '', 1), 's260-writings-slim'));
    dynamic_sidebar('s260-sidepart');
    ?>
</aside>
