<?php
defined('ABSPATH') || exit;
?>
<aside class="s177-flank" aria-label="Cột phụ">
    <?php
    echo s177_section('Đọc tiếp', s177_post_grid(s177_posts(5, '', 1), 's177-stories-slim'));
    dynamic_sidebar('s177-flank');
    ?>
</aside>
