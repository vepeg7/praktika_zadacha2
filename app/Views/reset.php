<?php
$token = $_GET['token'] ?? '';
$user = (new App\Models\User())->findByToken($token);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password reset &mdash; Hungry People</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>

<div class="reset">
    <div class="reset__box">
        <a href="index.php"><img class="reset__logo" src="images/sign.svg" alt="Hungry People"></a>

        <?php if (!$user) { ?>
            <h3 class="auth__title">Link is not valid</h3>
            <p class="text-center">This link was already used or it is wrong. Please ask for a new one.</p>
            <div class="text-center"><a href="index.php" class="btn btn--gold">Go home</a></div>
        <?php } else { ?>
            <h3 class="auth__title">New password</h3>
            <form id="resetForm">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <input class="auth__input" type="password" name="password" placeholder="New password" required>
                <input class="auth__input" type="password" name="password2" placeholder="Repeat password" required>
                <button type="submit" class="btn btn--gold" style="width:100%">Save</button>
            </form>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
<script>
$('#resetForm').on('submit', function (e) {
    e.preventDefault();
    if ($(this).find('[name=password]').val() !== $(this).find('[name=password2]').val()) {
        alert('Passwords do not match');
        return;
    }
    $.post('index.php?route=api/auth/reset', $(this).serialize(), function (r) {
        alert(r.msg);
        if (r.status == 'ok') location.href = 'index.php';
    }, 'json');
});
</script>
</body>
</html>
