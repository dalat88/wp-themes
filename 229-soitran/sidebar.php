<?php
defined('ABSPATH') || exit;
?>
<aside class="s236-flank" aria-label="Cột phụ">
    <?php
    echo s236_section('Đọc tiếp', s236_post_grid(s236_posts(5, '', 1), 's236-pieces-slim'));
    dynamic_sidebar('s236-flank');
    ?>
</aside>
