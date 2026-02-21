<?php
$product1 = "Ламба";
$product2 = "Фэро";
$product3 = "ЛитЭнерджиКлассик";
$product4 = "ЛитЭнерджиЧипсы";
$product5 = "Нэскоффе";
$product6 = "СникерсКриспи";
$product7 = "БернЦитрусНоуШугар";
$product8 = "Яхта";
$product9 = "Дубаи";
$product10 = "ШМотки Версачи";
$product11 = "БррБррПатапим";
$product12 = "Балерино Капучино";
$product13 = "Тралолеро Тралала";
$product14 = "Миньён";
$product15 = "Лабуба";

$price1 = "2500";
$price2 = "3500";
$price3 = "2100";
$price4 = "3200";
$price5 = "3143";
$price6 = "3424";
$price7 = "7000";
$price8 = "999999";
$price9 = "242423";
$price10 = "123123";
$price11 = "666666";
$price12 = "777";
$price13 = "6767";
$price14 = "5252";
$price15 = "4242";

$products = [  
    $product1, $product2, $product3, $product4, $product5,  
    $product6, $product7, $product8, $product9, $product10,  
    $product11, $product12, $product13, $product14, $product15  
];  
  
$prices = [  
    $price1, $price2, $price3, $price4, $price5,  
    $price6, $price7, $price8, $price9, $price10,  
    $price11, $price12, $price13, $price14, $price15
    ]
    ?>
<div class="product-list">
    <h2>Товары и цены<h3>

    <?php for ($i = 0; $i < count ($products); $i++) { ?>
    <div class= "product-card">
        <div class="product-name"><?= $products[$i]?></div>
        <div class="product-price"><?= $prices[$i]?> Р</div>
    </div>
    <?php } ?>
</div>

<?php
$products2 = [
    "мэллстрой", "кислость", "вкусность", "мурино", "фог", "пт", "фейзы", "бкб", "мом", "мкб"
];
$prices2 = [
    "450", "250", "550", "1800", "950", "12000", "1100", "2500", "5000", "150"
]
?>
<div class="product-list">
    <h2>Товары и цены</h2>

    <?php for ($i = 0; $i < count($products2); $i++) { ?>
    <div class="product-card">
        <div class="product-name"><?= $products2[$i]?></div>
    <div class="product-price"><?= $prices2[$i]?> ₽</div>
    </div>
<?php } ?>
</div>

<?php
$items = [
    ['мк', 170],
    ['вк', 300],
    ['дровка', 250],
    ['мипо', 180],
    ['дк', 170],
    ['пудж', 280],
    ['сф', 100],
    ['сф Big', 300],
    ['рингмастер', 720],
    ['бистмастер', 300]
]
?>

<div class="product-list">
    <h2>Товары и цены 3 </h3>

    <?php foreach ($items as $item) { ?>
    <div class="product-card">
        <div class="product-name"><?= $item[0]?></div>
        <div class="product-price"><?= $item[1]?></div>
    </div>
<?php } ?>
</div>
<?php
$goods = [
    ['name' => 'луна', 'price' => 100],
    ['name' => 'венга', 'price' => 150],
    ['name' => 'морф', 'price' => 400],
    ['name' => 'урса', 'price' => 500],
    ['name' => 'пл', 'price' => 2100],
    ['name' => 'акс', 'price' => 2500],
    ['name' => 'динозавр', 'price' => 80],
    ['name' => 'тайд', 'price' => 80],
    ['name' => 'легионка', 'price' => 180],
    ['name' => 'бист', 'price' => 200],
]
?>

<div class="product-list">
    <h2>Товары и цены 4 </h3>

    <?php foreach ($goods as $item) { ?>
    <div class="product-card">
        <div class="product-name"><?= $item['name']?></div>
        <div class="product-price"><?= $item['price']?></div>
    </div>
<?php } ?>
</div>
<?php
$goodsRandom = [];
for ($i = 0; $i < 100; $i++) {
 $goodsRandom []= ['name' => $products[array_rand($products)], 'price' => $prices[array_rand($prices)]];
}

?>
<div class="product-list">
    <h2>Товары и цены 5 </h3>

    <?php foreach ($goodsRandom as $item) { ?>
    <div class="product-card">
        <div class="product-name"><?= $item['name']?></div>
        <div class="product-price"><?= $item['price']?></div>
    </div>
<?php } ?>
</div>
<?php
?>
<div class="product-list">
    <h2>Товары и цены 6</h3>

    <?php foreach ($goodsRandom as $item) { ?>
        <?php if (($item['price'] > 10000) and ($item['price'] < 15000)){?>
    <div class="product-card">
        <div class="product-name"><?= $item['name']?></div>
        <div class="product-price"><?= $item['price']?></div>
       </div>
    <?php } ?>
<?php } ?>
</div>