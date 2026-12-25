<?php
defined('ABSPATH') || exit;
?>
<aside class="s209-flank" aria-label="Cột phụ">
    <?php
    echo s209_section('Đọc tiếp', s209_post_grid(s209_posts(5, '', 1), 's209-pieces-slim'));
    dynamic_sidebar('s209-flank');
    ?>
</aside>
