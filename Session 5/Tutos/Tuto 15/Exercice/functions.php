<?php

function getBooks() {
    $path = __DIR__ . '/data/books.json';
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $books = json_decode($content , true);
        return is_array ($books) ? ($books) : [];
    } else {
        return [];
    }
}

function countBooks() {
    $books = getBooks();
    return count($books);
}

function availableBooks() {
    $books = getBooks();
    $availableBooks = [];
    foreach ($books as $book) {
        if ($book ["disponibilite"] == true)
        $availableBooks[] = $book;
    }
    return $availableBooks;
}

function countavailableBooks() {
    $countavailableBooks = availableBooks();
    return count($countavailableBooks);
}

function booksWithDateFilter() {
    $books = getBooks();
    $filterBooks = [];
    foreach ($books as $book) {
        if ($book ["annee_publication"] > 2000)
        $filterBooks[] = $book;
    }
    return $filterBooks;
}

function booksWithCategoryFilter($category) {
    $books = getBooks();
    $filterCategory = 0;
    foreach ($books as $book) {
        if ($book ["categorie"] == $category)
        $filterCategory++;
    }
    return $filterCategory;
}

?>