<?php
    function renderAlert($type, $messages = []): string
    {
        if (empty($messages)) return "";

        ob_start(); ?>

        <div class="mb-6 p-4 bg-red-50 border-l-4 rounded-r-lg
            <?= $type === 'error' ? 'border-red-500 text-red-700' : 'border-green-500 text-green-700'; ?>
        ">
            <p class="font-bold"><?= $type === 'error' ? 'Hiba történt:' : 'Szuper!'; ?></p>
            <?php if (sizeof($messages) > 1): ?>
                <ul class="list-disc ml-5 mt-1">
                    <?php foreach ($messages as $message): ?>
                        <li><?= htmlspecialchars($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p><?= htmlspecialchars($messages[0]) ?></p>
            <?php endif; ?>
        </div>

        <?php
        return ob_get_clean();
    }
?>