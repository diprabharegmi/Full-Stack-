<!-- Exercise 6 -->

<?php

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
    ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
    ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
];


$lowStockProducts = array_filter($products, function($product) {
    return $product["stock"] < 10;
});


foreach ($lowStockProducts as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}

?> 