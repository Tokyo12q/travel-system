<?php
if (!is_dir('assets/js')) mkdir('assets/js', 0777, true);
file_put_contents('assets/js/chart.umd.min.js', file_get_contents('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js'));
file_put_contents('assets/js/anime.min.js', file_get_contents('https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js'));
echo "Downloads complete.";
?>
