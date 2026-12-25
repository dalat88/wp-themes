<?php
defined('ABSPATH') || exit;
?>
<aside class="s179-flank" aria-label="Cột phụ">
    <?php
    echo s179_section('Đọc tiếp', s179_post_grid(s179_posts(5, '', 1), 's179-stories-slim'));
    dynamic_sidebar('s179-flank');
    ?>
</aside>
