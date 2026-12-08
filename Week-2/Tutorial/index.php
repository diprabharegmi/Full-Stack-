 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
       <?php
        //Exercise 1
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        foreach ($categories as $category) {
            echo $category . "<br><br>";
        }


        //Exercise 2        
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";


        //Exercise 3 



        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
            ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
            ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
        ];

        foreach ($products as $product) {
            echo "ID: " . $product["id"] . "<br>";
            echo "Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: Rs. " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br><br>";
        }



        //Exercise 4 



        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
            ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
            ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
        ];

        foreach ($products as $product) {
            echo "Product Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: Rs. " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br>";
            echo "<br>";
        }



        //Exercise 5 



        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
            ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
            ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
        ];


        $filteredProducts = array_filter($products, function($product) {
            return $product["price"] > 500;
        });


        foreach ($filteredProducts as $product) {
            echo "Product Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: Rs. " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br>";
            echo "<br>";
        }

        //Exercise 6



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
      

      //Exercise 7
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
            ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
            ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
            ];

        
        $productNames = array_map(function($product) {
                return $product["name"];
            }, $products);

            
        foreach ($productNames as $name) {
                echo $name . "<br><br>";
            }

    //Exercise 8
        $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
        ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
        ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
    ];

    
    $productDisplay = array_map(function($product) {
        return $product["name"] . " - Rs. " . $product["price"];
    }, $products);

    
    foreach ($productDisplay as $item) {
        echo $item . "<br>";
    }
    //Exercise 9
        $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"HP Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>8],
        ["id"=>104, "name"=>"Samsung Phone", "category"=>"Phones", "price"=>35000, "stock"=>15],
        ["id"=>105, "name"=>"Bluetooth Headphones", "category"=>"Audio", "price"=>2500, "stock"=>10]
    ];

    
    $totalValue = array_reduce($products, function($accumulator, $product) {
        return $accumulator + ($product["price"] * $product["stock"]);
    }, 0);

    
    echo "Total Stock Value: Rs. " . $totalValue;

      ?>
</body>
</html>

