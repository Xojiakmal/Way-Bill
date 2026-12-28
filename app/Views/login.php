<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirish — WayBill</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 16px; background: #0f172a; color: #0f172a; font: 15px/1.5 system-ui, sans-serif; }
        main { width: 100%; max-width: 380px; background: #fff; border-radius: 16px; padding: 32px; }
        h1 { margin: 0; font-size: 22px; }
        p { margin: 4px 0 24px; color: #475569; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input[type=password] { width: 100%; padding: 12px 14px; border: 1px solid #94a3b8; border-radius: 10px; font: inherit; }
        input:focus-visible, button:focus-visible { outline: 3px solid #93c5fd; outline-offset: 1px; }
        button { width: 100%; margin-top: 16px; padding: 12px; border: 0; border-radius: 10px; background: #2563eb; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .error { margin: 0 0 16px; padding: 10px 14px; border-radius: 10px; background: #fff1f2; color: #9f1239; }
        code { display: block; margin-top: 12px; padding: 10px; border-radius: 8px; background: #f1f5f9; font-size: 13px; overflow-wrap: anywhere; }
    </style>
</head>
<body>
<main>
    <h1>WayBill</h1>
    <?php if (!empty($locked)): ?>
        <p>Tizim yopiq. Bazada haqiqiy shartnomalar bor, lekin parol o'rnatilmagan. Serverda shu buyruqni bajaring:
            <code>docker exec -it waybill_platform php bin/set_password.php</code></p>
    <?php else: ?>
        <p>Davom etish uchun ofis parolini kiriting.</p>
        <?php if (!empty($error)): ?><div class="error" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form action="/login" method="POST">
            <input type="hidden" name="next" value="<?= htmlspecialchars($next ?? '/') ?>">
            <label for="password">Parol</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required autofocus>
            <button type="submit">Kirish</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
