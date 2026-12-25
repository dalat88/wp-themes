<?php
defined('ABSPATH') || exit;
?>
<aside class="s256-flank" aria-label="Cột phụ">
    <?php
    echo s256_section('Đọc tiếp', s256_post_grid(s256_posts(5, '', 1), 's256-writings-slim'));
    dynamic_sidebar('s256-flank');
    ?>
</aside>
