<?php
defined('ABSPATH') || exit;
?>
<aside class="s251-flank" aria-label="Cột phụ">
    <?php
    echo s251_section('Đọc tiếp', s251_post_grid(s251_posts(5, '', 1), 's251-pieces-slim'));
    dynamic_sidebar('s251-flank');
    ?>
</aside>
