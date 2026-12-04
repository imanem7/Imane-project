<?php

require_once 'functions.php';

$books2000 = booksWithDateFilter();
$filterCategory1 = booksWithCategoryFilter("Roman");
$filterCategory2 = booksWithCategoryFilter("Conte");
$filterCategory3 = booksWithCategoryFilter("Developpement personnel");

require 'books-template.php';

?>