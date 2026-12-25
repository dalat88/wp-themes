<?php
defined('ABSPATH') || exit;
?>
<aside class="s270-flank" aria-label="Cột phụ">
    <?php
    echo s270_section('Đọc tiếp', s270_post_grid(s270_posts(5, '', 1), 's270-writings-slim'));
    dynamic_sidebar('s270-flank');
    ?>
</aside>
