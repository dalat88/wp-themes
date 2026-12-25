<?php
defined('ABSPATH') || exit;
?>
<aside class="s139-flank" aria-label="Cột phụ">
    <?php
    echo s139_section('Đọc tiếp', s139_post_grid(s139_posts(5, '', 1), 's139-writings-slim'));
    dynamic_sidebar('s139-flank');
    ?>
</aside>
