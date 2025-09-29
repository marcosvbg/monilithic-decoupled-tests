<?php

global $view;

?>

<tr id="<?php echo $view['cart.item']['orderlist_id'];?>" order="<?php echo $view['cart.item']['order_id'];?>">
    <td id="<?php echo $view['cart.item']['product_id'];?>"><?php echo $view['cart.item']['product_name'];?></td>
    <td><input id="quantity" class="quantity" type="number" value="<?php echo $view['cart.item']['quantity'];?>" onchange="updateQuantity(<?php echo $view['cart.item']['idx'];?>)"></td>
    <td id="unitPrice"><?php echo $view['cart.item']['unit_price'];?></td>
    <td id="price"><?php echo $view['cart.item']['price'];?></td>
    <td><button class="btn-sm removeItem" onclick="removeItem(<?php echo $view['cart.item']['idx'];?>)">Remover</button></td>
</tr>