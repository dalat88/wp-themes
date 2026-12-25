<?php
defined('ABSPATH') || exit;
?>
<aside class="s225-flank" aria-label="Cột phụ">
    <?php
    echo s225_section('Đọc tiếp', s225_post_grid(s225_posts(5, '', 1), 's225-writings-slim'));
    dynamic_sidebar('s225-flank');
    ?>
</aside>
