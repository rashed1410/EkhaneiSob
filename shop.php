<?php
require __DIR__.'/app/bootstrap.php'; $title='Shop';
$q=trim($_GET['q']??''); $sql="SELECT p.*,s.store_name FROM products p JOIN sellers s ON s.id=p.seller_id WHERE p.status='approved' AND p.active=1"; $args=[];
if($q!==''){$sql.=" AND (p.name LIKE ? OR p.description LIKE ? OR s.store_name LIKE ?)";$args=["%$q%","%$q%","%$q%"];}
$sql.=" ORDER BY p.id DESC";$st=db()->prepare($sql);$st->execute($args);$products=$st->fetchAll();
require __DIR__.'/app/header.php'; ?>
<div class="page-title"><span class="eyebrow">DISCOVER</span><h1>Shop all products</h1><p>Find something special from independent sellers.</p></div>
<form class="search"><input name="q" value="<?=e($q)?>" placeholder="Search products or stores"><button class="button">Search</button></form>
<div class="products"><?php foreach($products as $p): ?><article class="product"><a class="product-photo" href="product.php?id=<?=(int)$p['id']?>"><?php if($p['image']): ?><img src="uploads/products/<?=e($p['image'])?>" alt="<?=e($p['name'])?>"><?php else: ?><span>PRODUCT</span><?php endif;?></a><small><?=e($p['store_name'])?></small><h3><a href="product.php?id=<?=(int)$p['id']?>"><?=e($p['name'])?></a></h3><strong>৳<?=number_format((float)($p['sale_price']?:$p['price']),2)?></strong></article><?php endforeach;?></div>
<?php if(!$products): ?><div class="empty"><h2>No products found</h2><p>Try a different search or check back soon.</p></div><?php endif; ?>
<?php require __DIR__.'/app/footer.php'; ?>