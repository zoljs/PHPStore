<?php
    require_once __DIR__ . '/../../src/models/Product.php';
    function renderProductCard($product): string
    {
        $id = $product->getId();
        $imgUrl = "https://picsum.photos/seed/" . $id . "/600/400";
        $name = htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8');
        $formattedPrice = $product->getFormattedPrice();

        return ("
            <div class='bg-white shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow'>
                <img src='$imgUrl' alt='$name' class='w-full h-72 object-cover'>
                <div class='p-5 text-center'>
                    <h3 class='text-lg text-slate-900 mb-1'>$name</h3>
                    <p class='text-slate-600 font-semibold text-md mb-4'>$formattedPrice Ft</p>
                    
                    <form action='cart_action.php' method='POST'>
                        <input type='hidden' name='product_id' value='$id'>
                        <button type='submit' class='w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 transition active:scale-95'>
                            Kosárhoz ad
                        </button>
                    </form>
                </div>
            </div>
        ");
    }