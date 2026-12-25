<?php
defined('ABSPATH') || exit;
?>
<aside class="s109-flank" aria-label="Cột phụ">
    <?php
    echo s109_section('Đọc tiếp', s109_post_grid(s109_posts(5, '', 1), 's109-stories-slim'));
    dynamic_sidebar('s109-flank');
    ?>
</aside>
