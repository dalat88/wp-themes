<?php
defined('ABSPATH') || exit;
?>
<aside class="s216-flank" aria-label="Cột phụ">
    <?php
    echo s216_section('Đọc tiếp', s216_post_grid(s216_posts(5, '', 1), 's216-writings-slim'));
    dynamic_sidebar('s216-flank');
    ?>
</aside>
