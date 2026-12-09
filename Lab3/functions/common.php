<?php
function formatPrice($price,$currency="d")
{
    return number_format($price,0,",",".")."$currency";
}
function getTotalQuantity($products)
{
    $total=0;
    foreach($products as $product)
        {
            $total+=$product['quantity'];
        }
    return $total;
}
function getTotalPrice($products)
{
    $total=0;
    foreach($products as $product)
        {
            $total+=$product['quantity']*$product['price'];
        }
    return $total;
}
function showProductTable($products, $tableTitle)
{

    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Ma SP</th>
                <th>Ten san pham</th>
                <th width='120'>So lượng</th>
                <th width='180' class='text-end'>Gia nhap</th>
            </tr>
        </thead>
        <tbody>
    ";
    foreach ($products as $key => $product){
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname' ]}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price']) . "</td>";
        echo "</tr>";
    }
    echo "
    </tbody>
        <tfoot class='table-warning fw-bold'>
        <tr>
        <td colspan='3' class='text-end'>Tong cong</td>
        <td class='text-center'>" . getTotalQuantity($products) . "</td>
        <td></td>
        </tr>
    </tfoot>
    ";
    echo "</table>";
}
?>