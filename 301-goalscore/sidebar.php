<?php
defined('ABSPATH') || exit;
?>
<aside class="s201-flank" aria-label="Cột phụ">
    <?php
    echo s201_section('Đọc tiếp', s201_post_grid(s201_posts(5, '', 1), 's201-postlist-slim'));
    dynamic_sidebar('s201-flank');
    ?>
</aside>
