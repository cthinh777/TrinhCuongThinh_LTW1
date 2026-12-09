<?php require __DIR__ . "/includes/header.php"; 
 require __DIR__ . "/functions/common.php"; 
 // Danh sach Laptop
$products_C1 = [
["id" =>"LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000, "image" => "dell.jpg"],
["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000, "image" => "hp.jpg"],
// ...
];
// Danh sách Phụ kiện
$products_C2 = [
["id" =>"PK001", "proname" =>"Chuot Logitech M331", "quantity" => 30, "price" => 320000, "image" => "m331.jpg"],
["id" => "PK002", "proname" => "Ban phim DareU EK87", "quantity" => 20, "price" => 690000, "image" => "ek87.jpg"],
// ...
];

 ?>


<main class="container my-5">
    <section>
        <h2>Lorem ipsum dolor sit amet.</h2>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Iste officia earum culpa dolorem omnis porro aut. Numquam, ullam enim! Aliquid modi delectus, temporibus dicta consequatur iusto similique, numquam qui deleniti quos sint error eveniet nam reiciendis accusamus nobis eos blanditiis, recusandae pariatur. Placeat eveniet dolore mollitia nobis commodi corrupti inventore numquam quaerat? Quas vel ipsam odio saepe obcaecati non modi eos dicta, voluptates aliquid suscipit fuga aliquam atque neque perferendis natus rem. Consectetur nulla, error sed illum doloribus minus dolor, ad, rem dignissimos modi distinctio dolorem minima? Voluptas praesentium atque laborum recusandae aperiam qui a, tenetur fuga excepturi aut maiores.</p>
    </section>
    <section>
        <h2>Lorem ipsum dolor sit amet.</h2>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Iste officia earum culpa dolorem omnis porro aut. Numquam, ullam enim! Aliquid modi delectus, temporibus dicta consequatur iusto similique, numquam qui deleniti quos sint error eveniet nam reiciendis accusamus nobis eos blanditiis, recusandae pariatur. Placeat eveniet dolore mollitia nobis commodi corrupti inventore numquam quaerat? Quas vel ipsam odio saepe obcaecati non modi eos dicta, voluptates aliquid suscipit fuga aliquam atque neque perferendis natus rem. Consectetur nulla, error sed illum doloribus minus dolor, ad, rem dignissimos modi distinctio dolorem minima? Voluptas praesentium atque laborum recusandae aperiam qui a, tenetur fuga excepturi aut maiores.</p>

    </section>
    <section>
        <h2>Lorem ipsum dolor sit amet.</h2>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Iste officia earum culpa dolorem omnis porro aut. Numquam, ullam enim! Aliquid modi delectus, temporibus dicta consequatur iusto similique, numquam qui deleniti quos sint error eveniet nam reiciendis accusamus nobis eos blanditiis, recusandae pariatur. Placeat eveniet dolore mollitia nobis commodi corrupti inventore numquam quaerat? Quas vel ipsam odio saepe obcaecati non modi eos dicta, voluptates aliquid suscipit fuga aliquam atque neque perferendis natus rem. Consectetur nulla, error sed illum doloribus minus dolor, ad, rem dignissimos modi distinctio dolorem minima? Voluptas praesentium atque laborum recusandae aperiam qui a, tenetur fuga excepturi aut maiores.</p>

    </section>
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sach Loai C1"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sach Loai C2"); ?>
    </section>

    <section class="mb-5">
    <h2>Lorem ipsum dolor sit amet .</h2>
    <p> Lorem ipsum dolor, sit amet consectetur adipisicing elit. Consequuntur consequatur labore accusantium libero quos earum eveniet asperiores cum suscipit similique illum culpa nulla tenetur, totam sapiente vitae, quidem voluptatum ratione. Autem reiciendis ipsum, voluptas inventore sit id sed dolore unde numquam, laboriosam culpa, molestiae amet nulla distinctio maiores officia? Provident.
    </p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>