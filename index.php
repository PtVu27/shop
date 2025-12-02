<?php
require_once './core/boot.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $product_list = get_all_products();
    $category_list = get_all_categories();
    
    include_once './view/_home.php';
}