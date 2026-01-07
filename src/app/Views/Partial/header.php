<header class="sticky top-0 z-[1000] flex h-[90px] w-full items-center justify-between border-b border-gray-100 bg-white/85 px-[5%] backdrop-blur-[20px] transition-all duration-300">
    <!-- Logo Container -->
    <div class="flex items-center">
        <a href="<?= base_url('/') ?>" class="font-serif text-[1.8rem] font-bold tracking-tighter text-gray-900 hover:opacity-80 transition-opacity">
            <span>TapisMarket</span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="hidden lg:flex">
        <ul class="flex items-center gap-10">
            <?php 
            $menuItems = [
                '/' => 'Accueil',
                '#' => 'Catalogue',
                '##' => 'Mon Compte'
            ];
            foreach($menuItems as $url => $label): 
                $isActive = ($url === base_url('/'));
            ?>
                <li>
                    <a href="<?= $url ?>" class="group relative text-base font-medium transition-colors hover:text-[#b4690e] <?= $isActive ? 'text-[#b4690e]' : 'text-gray-900' ?>">
                        <?= $label ?>
                        <span class="absolute -bottom-1 left-0 h-[2px] w-0 bg-[#b4690e] transition-all duration-300 ease-out group-hover:w-full <?= $isActive ? 'w-full' : '' ?>"></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Header Actions -->
    <div class="flex items-center gap-6">
        <!-- Panier -->
        <a href="#" class="relative flex items-center text-gray-900 transition-transform hover:scale-110 hover:text-[#b4690e]" aria-label="Panier">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
            </svg>
            <span class="absolute -right-1.5 -top-1.5 flex h-[18px] w-[18px] items-center justify-center rounded-full bg-[#b4690e] text-[0.7rem] font-bold text-white shadow-sm">0</span>
        </a>

        <!-- Bouton Connexion -->
        <a href="#" class="hidden rounded-full bg-[#111827] px-7 py-3 text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 hover:bg-[#374151] hover:shadow-lg sm:flex">
            Connexion
        </a>
    </div>
</header>