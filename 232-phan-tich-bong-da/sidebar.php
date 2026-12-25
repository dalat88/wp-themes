<?php
defined('ABSPATH') || exit;
?>
<aside class="s133-flank" aria-label="Cột phụ">
    <?php
    echo s133_section('Đọc tiếp', s133_post_grid(s133_posts(5, '', 1), 's133-stories-slim'));
    dynamic_sidebar('s133-flank');
    ?>
</aside>
