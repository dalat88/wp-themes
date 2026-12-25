<?php
defined('ABSPATH') || exit;
?>
<aside class="s123-flank" aria-label="Cột phụ">
    <?php
    echo s123_section('Đọc tiếp', s123_post_grid(s123_posts(5, '', 1), 's123-pieces-slim'));
    dynamic_sidebar('s123-flank');
    ?>
</aside>
