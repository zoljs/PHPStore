<?php
    session_start();

    require_once __DIR__ . '/../src/helpers/auth.php';
    require_once __DIR__ . '/../views/components/alert.php';

    if (isLoggedIn()) {
        header('Location: index.php');
        exit;
    }

    $storedUser = 'admin';
    $storedPasswordHash =
            '$2y$10$2uDeq.rNtLlYKlBwHDlUHu1h4CcSDGAKtoDYvNoi35YhSxdVHmsku';

    $user = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = $_POST['user'] ?? '';
        $password = $_POST['password'] ?? '';


        if ($user === $storedUser && password_verify($password, $storedPasswordHash)) {
            $_SESSION['is_logged_in'] = true;
            $_SESSION['user_name'] = $user;

            header('Location: index.php');
            exit;
        }

        $_SESSION['login_error'] = ['Hibás jelszó vagy felhasználónév!'];
        header('Location: login.php');
        exit;
    }
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Login | 06</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body
        class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-slate-200 text-slate-800"
>
<main class="flex min-h-screen items-center justify-center p-6">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-xl">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Bejelentkezés
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Jelentkezz be a folytatáshoz
            </p>
        </div>

        <?php if(isset($_SESSION['login_error'])) {
            echo renderAlert(type: 'error', messages: $_SESSION['login_error']);
            unset($_SESSION['login_error']);
        } ?>

        <form action="login.php" method="post" class="space-y-5">
            <div class="space-y-2">
                <label for="user" class="block text-sm font-medium text-slate-700">
                    Felhasználónév <span class="text-destructive">*</span>
                </label>
                <input
                        type="text"
                        id="user"
                        name="user"
                        value="<?= htmlspecialchars($user, ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                        placeholder="admin"
                />
            </div>

            <div class="space-y-2">
                <label for="password" class="block text-sm font-medium text-slate-700">
                    Jelszó <span class="text-destructive">*</span>
                </label>
                <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                        placeholder="••••••••"
                />
            </div>

            <div class="pt-2">
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-slate-300">
                    Belépés
                </button>
            </div>
        </form>
    </div>
</main>
</body>
</html>