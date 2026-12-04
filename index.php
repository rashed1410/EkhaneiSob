<?php
require __DIR__.'/app/bootstrap.php';
$title='Home';
$products=db()->query("SELECT p.*, s.store_name FROM products p JOIN sellers s ON s.id=p.seller_id WHERE p.status='approved' AND p.active=1 ORDER BY p.id DESC LIMIT 8")->fetchAll();
require __DIR__.'/app/header.php';
?>
<section class="hero"><div><span class="eyebrow">GATHER MARKETPLACE</span><h1>Good finds.<br><em>Great sellers.</em></h1><p>Discover products from independent stores, all in one place.</p><a class="button" href="shop.php">Explore the marketplace →</a></div><div class="hero-art"><div class="circle"></div><div class="bag bag-a"></div><div class="bag bag-b"></div><b>SHOP<br>LOCAL</b></div></section>
<section class="section-head"><div><span class="eyebrow">THE LATEST FINDS</span><h2>Featured products</h2></div><a href="shop.php">View all →</a></section>
<div class="products"><?php foreach($products as $p): ?><article class="product"><a class="product-photo" href="product.php?id=<?=(int)$p['id']?>"><?php if($p['image']): ?><img src="uploads/products/<?=e($p['image'])?>" alt="<?=e($p['name'])?>"><?php else: ?><span>PRODUCT</span><?php endif; ?></a><small><?=e($p['store_name'])?></small><h3><a href="product.php?id=<?=(int)$p['id']?>"><?=e($p['name'])?></a></h3><strong>৳<?=number_format((float)($p['sale_price'] ?: $p['price']),2)?></strong></article><?php endforeach; ?></div>
<section class="seller-cta"><div><span class="eyebrow">SELL WITH GATHER</span><h2>Turn your products into someone’s next favorite.</h2></div><a class="button button-light" href="auth/register.php?role=seller">Open your store →</a></section>
<?php require __DIR__.'/app/footer.php'; ?>