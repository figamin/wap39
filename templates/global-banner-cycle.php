<?php
$files = scandir('static/global/', SCANDIR_SORT_NONE);
$files = array_diff($files, ['.', '..']);

$banner_filename = $files[array_rand($files)];

$board_name = pathinfo($banner_filename, PATHINFO_FILENAME);

session_start();
$_SESSION['banner_url'] = "/static/global/$banner_filename";
$_SESSION['board_url'] = "//39chan.moe/$board_name";

header("Location: /static/global/$banner_filename", true, 307);
header('Cache-Control: no-cache');