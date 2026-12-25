<?php
defined('ABSPATH') || exit;
?>
<aside class="s202-flank" aria-label="Cột phụ">
    <?php
    echo s202_section('Đọc tiếp', s202_post_grid(s202_posts(5, '', 1), 's202-postlist-slim'));
    dynamic_sidebar('s202-flank');
    ?>
</aside>
