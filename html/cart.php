<?php

    session_start();
    include 'components/alert.php';
    if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }

    // A layouthoz kell puffer
    ob_start();

    $products = [];
    $product_file = '../private/products.txt';

    $name = '';
    $email = '';
    $phone = '';

    $coupons = [];
    $coupon_file = '../private/coupons.txt';

    if (file_exists($product_file)) {
        $lines = file($product_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;

            list($product_id, $product_name, $product_price) = explode('|', $line);

            $products[$product_id] = [
                    'name' => $product_name,
                    'price' => (int)$product_price
            ];
        }
    }

    if (file_exists($coupon_file)) {
        $lines = file($coupon_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;

            list($coupon_code, $coupon_discount, $coupon_limit) = explode('|', $line);

            $coupons[$coupon_code] = [
                    'discount' => (int)$coupon_discount,
                    'limit' => (int)$coupon_limit
            ];
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $quantities = $_POST['qty'] ?? [];
        $coupon_code = trim($_POST['coupon'] ?? '');
        $applied_discount = 0;

        $errors = [];

        // Név ellenőrzés
        if (empty($name)) {
            $errors[] = "A név megadása kötelező!";
        }

        // Email ellenőrzés
        if (empty($email)) {
            $errors[] = "Az email megadása kötelező!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Érvénytelen email cím!";
        }

        // Telefonszám
        if (empty($phone)) {
            $errors[] = "A telefonszám megadása kötelező!";
        } elseif (!preg_match('/^[0-9 ]+$/', $phone)) {
            $errors[] = "A telefonszám csak számokat és szóközöket tartalmaz!";
        }

        // Kupon
        if (!empty($coupon_code)) {
            if (!isset($coupons[$coupon_code])) {
                $errors[] = "Érvénytelen kupon!";
            } elseif ($coupons[$coupon_code]['limit'] <= 0) {
                $errors[] = "Ez a kupon már nem használható!";
            } else {
                $applied_discount = $coupons[$coupon_code]['discount'];
            }
        }

        if (empty($errors)) {
            $order_id = rand(100000, 999999);
            $ordered_items = [];
            $total_sum = 0;
            $final_total = 0;

            // Simán lehetne ez a benti foreachben, de akkor kimaradna egy hibalehetőség.
            foreach ($quantities as $id => $qty) {
                $qty = (int)$qty;

                if (isset($products[$id]) && $qty > 0 && $qty <= 100)
                    $ordered_items[$id] = $qty;

                $total_sum += $products[$id]['price'] * $qty;
            }

            if (empty($ordered_items) && empty($errors)) {
                $errors[] = "Üres rendelést nem lehet leadni!";
            }

            if (empty($errors)) {
                $final_total = $total_sum;

                $coupon_info_text = "";
                // Kupon limit csökkentés
                if ($applied_discount > 0) {
                    // Memóriában levonjuk a limitet
                    $coupons[$coupon_code]['limit']--;
                    // Kedvezményes ár
                    $final_total = $total_sum * (1 - ($applied_discount / 100));
                    $coupon_info_text = "Használt kupon: $coupon_code (-$applied_discount%)\n";

                    // Mentsük a fájlt
                    $new_coupon_data = "";
                    foreach ($coupons as $code => $data) {
                        $new_coupon_data .= "$code|{$data['discount']}|{$data['limit']}\n";
                    }

                    file_put_contents($coupon_file, $new_coupon_data);
                }

                $content = "RENDELÉSI Azonosító: #$order_id\n";
                $content .= "Időpont: " . date('Y-m-d H:i:s') . "\n";
                $content .= "---------------------------\n";
                $content .= "Vevő neve: $name\n";
                $content .= "Email: $email\n";
                $content .= "Telefon: +$phone\n";
                $content .= "---------------------------\n";
                $content .= "Rendelt termékek:\n";

                foreach ($ordered_items as $id => $qty) {
                    $content .= "- " . $products[$id]['name'] . ": $qty db (" . ($products[$id]['price'] * $qty) . " Ft)\n";
                }

                $content .= "---------------------------\n";
                if (!empty($coupon_info_text)) {
                    $content .= $coupon_info_text;
                    $content .= "Eredeti ár: $total_sum Ft\n";
                }
                $content .= "FIZETENDŐ ÖSSZESEN: $final_total Ft\n";

                $save_path = '../private/' . $order_id . '.txt';
                file_put_contents("$save_path", $content);

                $_SESSION['success_order'] = ["Sikeres rendelés! Azonosító: #$order_id"];

                $name = $email = $phone = "";
                unset($_POST['qty']);
                unset($_POST['coupon']);
                unset($_SESSION['cart']);

                header("Location: cart.php");
                exit;
            }
        }
    }
?>
<div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl overflow-hidden">

    <div class="bg-slate-900 p-8 text-white flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Rendelés leadása</h1>
        </div>
    </div>

    <div class="p-8">
        <?php if (!empty($errors)) echo renderAlert('error', $errors); ?>

        <?php if (isset($_SESSION['success_order'])) {
            echo renderAlert('success', $_SESSION['success_order']);
            unset($_SESSION['success_order']);
        } ?>

        <form action="" method="POST" class="space-y-8">

            <div class="overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Termék</th>
                        <th class="px-6 py-4 font-semibold">Ár</th>
                        <th class="px-6 py-4 font-semibold text-center flex justify-self-end">Mennyiség</th>
                        <th class="px-6 py-4 w-5 font-semibold text-center"></th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">

                        <?php
                            $total_cart_sum = 0;
                            if (empty($_SESSION['cart'])):
                        ?>
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500 italic">
                                    A kosarad jelenleg üres.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($_SESSION['cart'] as $product_id => $qty_in_session): ?>

                                <?php
                                    // Megkeressük a termék adatait a beolvasott listából az ID alapján
                                    $item = $products[$product_id] ?? null;

                                    $total_cart_sum += $qty_in_session * $item['price'];
                                    if (!$item) continue;
                                ?>

                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 font-medium">
                                        <label for="qty[<?= $product_id ?>]">
                                            <?= $item['name'] ?>
                                        </label>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500"><?= number_format($item['price'], 0, '', ' ') ?> Ft</td>
                                    <td class="px-6 py-4 text-center flex justify-self-end">
                                        <input type="number"
                                               name="qty[<?= $product_id ?>]"
                                               id="qty[<?= $product_id ?>]"
                                               value="<?= $_POST['qty'][$product_id] ?? $qty_in_session ?>"
                                               min="0" max="100"
                                               class="w-20 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                               onchange="updateQty('<?= $product_id ?>', this.value)"
                                        >
                                    </td>

                                    <td class="w-5 px-6 py-4 text-center">
                                        <button
                                                type="submit"
                                                class="text-red-500 hover:text-red-700 transition p-2"
                                                name="product_id"
                                                value="<?= $product_id ?>"
                                                formaction="cart_remove.php"
                                                formmethod="POST"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <tr>
                                <td colspan='4' class="px-6 py-4 font-medium">
                                    Összesen: <?= $total_cart_sum ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-xl border border-slate-200">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-lg font-semibold border-b border-slate-200 pb-2 mb-4">Vevő adatai</h3>
                </div>

                <div class="space-y-2">
                    <label for="name" class="text-sm font-medium text-slate-700">Név</label>
                    <input type="text" name="name" id="name" value="<?= htmlspecialchars($name ?? '') ?>"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Mikorka Kálmán">
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($email ?? '') ?>"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="nev@pelda.hu">
                </div>

                <div class="space-y-2 col-span-1 md:col-span-2">
                    <label for="phone" class="text-sm font-medium text-slate-700">Telefonszám (+36...)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-slate-400">+</span>
                        <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($phone ?? '') ?>"
                               class="pl-8 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="36 30 123 4567">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="coupon" class="text-sm font-medium text-slate-700">Kuponkód (opcionális)</label>
                    <input type="text" name="coupon" id="coupon" value="<?= htmlspecialchars($_POST['coupon'] ?? '') ?>"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                           placeholder="PL: FREE10">
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-4 px-6 rounded-xl transition duration-200 shadow-lg transform hover:-translate-y-1 active:scale-95">
                Rendelés leadása
            </button>
        </form>
    </div>
</div>

<?php
    $content = ob_get_clean();

    $title = "Kosár | PHPStore";

    include 'layout.php';
?>

<script>
    function updateQty(id, val) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'cart_change_quantity.php';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'product_id';
        idInput.value = id;

        const qtyInput = document.createElement('input');
        qtyInput.type = 'hidden';
        qtyInput.name = 'quantity';
        qtyInput.value = val;

        form.appendChild(idInput);
        form.appendChild(qtyInput);
        document.body.appendChild(form);
        form.submit();
    }
</script>
