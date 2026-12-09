<div 
    x-data="{ pageLoading: true }" 
    x-init="setTimeout(() => pageLoading = false, 800)"
    class="aqua-loading fixed inset-0 z-[9999] items-center justify-center transition-opacity duration-500"
    :class="pageLoading ? 'flex opacity-100' : 'hidden opacity-0'"
    wire:loading.delay.class="!flex !opacity-100"
>
    <div class="text-center px-4">
        {{-- Illustration Loading --}}
        <div class="aqua-loading-mark relative mx-auto mb-8 flex h-40 w-40 items-center justify-center">
            <span></span><span></span><span></span>
            <img src="{{ asset('images/logocsc.png') }}" alt="CSC" class="relative z-10 h-20 w-20 object-contain">
        </div>

        {{-- Text Info --}}
        <h3 class="mb-2 text-xl font-black uppercase tracking-tight">Cikampek Swimming Club</h3>
        <p class="text-[10px] font-bold uppercase tracking-[0.24em]">Menyiapkan pengalaman Aqua Motion</p>
        
        {{-- Progress Bar Mini --}}
        <div class="aqua-loading-track mx-auto mt-8 h-1.5 w-64 overflow-hidden rounded-full">
            <div></div>
        </div>
    </div>
</div>
