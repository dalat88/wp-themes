<?php
defined('ABSPATH') || exit;
?>
<aside class="s169-flank" aria-label="Cột phụ">
    <?php
    echo s169_section('Đọc tiếp', s169_post_grid(s169_posts(5, '', 1), 's169-writings-slim'));
    dynamic_sidebar('s169-flank');
    ?>
</aside>
