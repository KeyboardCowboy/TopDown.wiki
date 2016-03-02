<?php

require_once 'vendor/keyboardcowboy/topdown/TopDown.php';

$sidebar = new TopDown();
$sidebar->title = 'FIFA Confederations';
$sidebar->format = TopDown::ORDERED;

$sidebar->create('_Sidebar.md');
