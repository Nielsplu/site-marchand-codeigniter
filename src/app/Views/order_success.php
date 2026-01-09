<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Commande confirmée - TapisMarket</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="refresh" content="5;url=<?= base_url('/') ?>" />
    <link rel="stylesheet" href="<?= base_url('Styles/style.css?v=' . time()) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        setTimeout(function(){
            window.location.href = '<?= base_url('/') ?>';
        }, 5000);
    </script>
</head>
<body>

<header>
    <div class="header-left">
        <a href="<?= base_url('/') ?>" class="logo-container">
            <span>TapisMarket</span>
        </a>
    </div>
</header>
<main>
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 80vh; text-align: center;">
        <img src="https://cdn-icons-png.flaticon.com/512/148/148767.png" alt="Check" style="width: 80px; margin-bottom: 30px; filter: invert(36%) sepia(93%) saturate(1376%) hue-rotate(88deg) brightness(103%) contrast(106%);">
        
        <h1 style="font-size: 2.5rem; margin-bottom: 20px; color: var(--primary);">Merci pour votre commande !</h1>
        <p style="font-size: 1.2rem; color: var(--text-muted); max-width: 500px; margin-bottom: 30px;">
            Votre commande a été enregistrée avec succès. Vous recevrez bientôt un email de confirmation.
        </p>
        
        <p style="font-size: 0.9rem; color: #888;">
            Redirection vers l'accueil dans <span id="countdown">5</span> secondes...
        </p>
        
        <a href="<?= base_url('/') ?>" class="btn-primary" style="margin-top: 20px;">Retour à l'accueil maintenant</a>
    </div>
</main>
<script>
    let seconds = 5;
    const countdown = document.getElementById('countdown');
    setInterval(() => {
        seconds--;
        if(seconds >= 0) countdown.textContent = seconds;
    }, 1000);
</script>
</body>
</html>
