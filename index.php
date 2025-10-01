<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./download.jpg">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Product | Home page</title>
</head>

<body class="bg-black text-white p-10">

    <?php include 'navbar.php' ?>

    <main>
        <h1 class="text-4xl font-bold mb-8 text-white drop-shadow-lg">
            Recent Created Products
        </h1>


        <?php
        $dataFile = "products.json";
        $products = [];
        if (file_exists($dataFile)) {
            $products = json_decode(file_get_contents($dataFile), true);
        }
        ?>

        <div style="display:flex;flex-wrap:wrap;gap:20px;margin-top:20px;">
        <?php foreach(array_reverse($products) as $p): ?>
            <div style="background:#222;padding:15px;border-radius:8px;width:300px;">
                <img class="rounded-lg mb-5" src="uploads/<?php echo $p['image']; ?>" width="100%" height="100%">
                <h2 class="mb-5 font-bold text-2xl"><?php echo htmlspecialchars($p['name']); ?></h2>
                <p class="font-bold text-xl">$<?php echo htmlspecialchars($p['price']); ?></p>
                <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition duration-200 cursor-pointer">
                    More ... 
                </button>
            </div>
        <?php endforeach; ?>
    </div>
    </main>
</body>

</html>

<!-- <div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
    <a href="#">
        <img class="rounded-t-lg" src="./download.jpg" alt="" />
    </a>
    <div class="p-5">
        <a href="#">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Glass and Laptop</h5>
        </a>
        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">Price: 100$</p>

    </div>
</div> -->