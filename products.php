<?php
require 'vendor/autoload.php';
$config = require 'config.php';

use GuzzleHttp\Client;

$client = new Client();

try {
    // We are passing the secret_key from your config.php into the 'auth' array
    $response = $client->request('GET', 'https://api.stripe.com/v1/products', [
        'auth' => [$config['secret_key'], ''] 
    ]);

    $data = json_decode($response->getBody(), true);
    $products = $data['data'];
} catch (\GuzzleHttp\Exception\ClientException $e) {
    // This will print the exact error message from Stripe
    echo 'Stripe Error: ' . $e->getResponse()->getBody()->getContents();
    exit;
} catch (Exception $e) {
    die("General Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stripe Product Catalog</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; padding: 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .card img { max-width: 100%; border-radius: 8px; margin-bottom: 15px; }
        .card h3 { margin: 10px 0; color: #333; }
        .price { color: #2ecc71; font-weight: bold; font-size: 1.2em; }
        button { background: #6772e5; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 15px; transition: 0.3s; }
        button:hover { background: #5469d4; }
    </style>
</head>
<body>

    <h1>Product Catalog</h1>
    <div class="grid">
        <?php foreach ($products as $product): ?>
        <div class="card">
            <?php if (!empty($product['images'])): ?>
                <img src="<?= $product['images'][0] ?>" alt="<?= $product['name'] ?>">
            <?php endif; ?>
            
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <p><?= htmlspecialchars($product['description'] ?? 'No description available') ?></p>
            
            <form action="checkout.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <button type="submit">Buy Now</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

</body>
</html>