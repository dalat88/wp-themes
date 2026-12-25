<?php
defined('ABSPATH') || exit;
?>
<aside class="s114-flank" aria-label="Cột phụ">
    <?php
    echo s114_section('Đọc tiếp', s114_post_grid(s114_posts(5, '', 1), 's114-pieces-slim'));
    dynamic_sidebar('s114-flank');
    ?>
</aside>
