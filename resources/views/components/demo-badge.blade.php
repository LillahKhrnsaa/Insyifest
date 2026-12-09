@if(config('app.demo_mode', false))
<div class="fixed top-0 right-0 z-[10000] pointer-events-none overflow-hidden w-48 h-48">
    <div class="demo-ribbon absolute text-xs font-black px-12 py-2 transform rotate-45 top-[45px] -right-[55px] uppercase tracking-[0.2em] text-center w-[250px]">
        Aqua Motion · Demo
    </div>
</div>
@endif
