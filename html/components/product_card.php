<?php
    function renderProductCard($id, $product) {
        $imgUrl = "https://picsum.photos/seed/" . (int)$id . "/600/400";
        $formattedPrice = number_format($product['price'], 0, '', ' ');

        return ("
            <div class='bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow'>
                <img src='{$imgUrl}' alt='{$product['name']}' class='w-full h-48 object-cover'>
                <div class='p-5'>
                    <h3 class='text-lg font-bold text-slate-900 mb-1'>{$product['name']}</h3>
                    <p class='text-blue-600 font-bold text-xl mb-4'>{$formattedPrice} Ft</p>
                    
                    <form action='cart_action.php' method='POST'>
                        <input type='hidden' name='product_id' value='{$id}'>
                        <button type='submit' class='w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 rounded-xl transition active:scale-95'>
                            Kosárhoz ad
                        </button>
                    </form>
                </div>
            </div>
        ");
    };