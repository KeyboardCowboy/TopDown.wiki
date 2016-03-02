<?php

require_once 'vendor/keyboardcowboy/topdown/TopDown.php';

$sidebar = new GitHubWikiSidebar();
$sidebar->title = 'FIFA Confederations';
$sidebar->format = TopDown::ORDERED;

$sidebar->create();
