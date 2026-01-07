<article class="group bg-white border border-transparent rounded-2xl overflow-hidden transition-all duration-300 flex flex-col relative hover:-translate-y-2 hover:shadow-xl">
    <!-- Image -->
    <a href="<?= base_url('product/' . $product->id) ?>" class="relative block pt-[130%] overflow-hidden bg-gray-100 rounded-t-2xl">
        <img src="<?= base_url('images/' . esc($product->image)) ?>" 
             alt="<?= esc($product->title) ?>" 
             class="absolute top-0 left-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1600166898405-da9535204843?q=80&w=400';">
    </a>
    
    <!-- Details -->
    <div class="p-6 flex-1 flex flex-col">
        <div>
            <!-- Title -->
            <h3 class="text-xl mb-1.5 font-serif font-bold text-gray-900 leading-tight">
                <a href="<?= base_url('product/' . $product->id) ?>">
                    <?= esc($product->title) ?>
                </a>
            </h3>
            
            <!-- Subtitle/Description -->
            <p class="text-sm text-slate-500 mb-4 line-clamp-2"><?= esc($product->short_description) ?></p>
        </div>
        
        <!-- Footer -->
        <div class="mt-auto flex justify-between items-center pt-5 border-t border-slate-100">
            <!-- Price -->
            <span class="text-2xl font-bold text-gray-900 font-sans"><?= $product->getFormattedPrice() ?></span>
            
            <!-- Buy Button -->
            <button class="bg-gray-900 text-white px-5 py-2.5 rounded-full font-semibold text-sm inline-flex items-center justify-center gap-2 shadow-sm transition-all duration-300 hover:bg-gray-700 hover:-translate-y-0.5 hover:shadow-lg">
                <span>Acheter</span>
            </button>
        </div>
    </div>
</article>
