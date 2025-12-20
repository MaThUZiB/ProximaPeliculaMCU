<?php

require_once 'funtions.php';
require_once 'const.php';
require_once 'clases/NextMovie.php';

$next_movie = NextMovie::fetch_and_create_movie(API_URL);
$next_movie_data = $next_movie->get_data();

?>

<?php render_template('head', ["title" => $next_movie_data["title"]]); ?>
<?php render_template('main', array_merge(
    $next_movie_data,
    ["untilMessage" => $next_movie->get_until_message()]
    )); ?>
<?php render_template('styles'); ?>

