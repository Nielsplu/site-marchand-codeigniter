<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Commande confirmée - TapisMarket</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <meta http-equiv="refresh" content="5;url=<?= base_url('/') ?>" />

    <link rel="stylesheet" href="<?= base_url('Styles/style.css?v=' . time()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Onest', 'sans-serif'],
                        serif: ['"DM Serif Display"', 'serif'],
                    },
                    colors: {
                        primary: '#111827',
                    }
                }
            }
        }
    </script>

    <script>
        setTimeout(function() {
            window.location.href = '<?= base_url('/') ?>';
        }, 5000);
    </script>
</head>

<body class="bg-white font-sans text-gray-900 flex flex-col min-h-screen">

    <header>
        <div class="header-left">
            <a href="<?= base_url('/') ?>" class="logo-container">
                <span>TapisMarket</span>
            </a>
        </div>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center text-center px-4 -mt-10">

        <div class="mb-8">
            <img src="https://cdn-icons-png.flaticon.com/512/148/148767.png"
                alt="Succès"
                class="w-20 h-20"
                style="filter: invert(36%) sepia(93%) saturate(1376%) hue-rotate(88deg) brightness(103%) contrast(106%);">
        </div>

        <h1 class="font-serif text-4xl md:text-5xl text-gray-900 mb-6">
            Merci pour votre commande !
        </h1>

        <p class="text-gray-500 text-lg md:text-xl max-w-lg leading-relaxed mb-8">
            Votre commande a été enregistrée avec succès. Vous recevrez bientôt un email de confirmation.
        </p>

        <p class="text-sm text-gray-400 font-medium mb-8">
            Redirection vers l'accueil dans <span id="countdown" class="font-bold text-gray-600">5</span> secondes...
        </p>

        <a href="<?= base_url('/') ?>" class="bg-primary text-white px-8 py-3.5 rounded-full font-bold text-sm hover:bg-gray-800 transition shadow-lg transform active:scale-[0.99]">
            Retour à l'accueil maintenant
        </a>

    </main>

    <script>
        let seconds = 5;
        const countdown = document.getElementById('countdown');
        setInterval(() => {
            seconds--;
            if (seconds >= 0) countdown.textContent = seconds;
        }, 1000);
    </script>

</body>

</html>