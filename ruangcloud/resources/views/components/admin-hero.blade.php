@props(['eyebrow', 'title', 'subtitle'])
{{-- Banner kepala panel Admin Console: emerald bertekstur, satu keluarga
     dengan banner Ringkasan. Tombol aksi ditaruh sebagai slot. --}}
<div class="relative mb-7 overflow-hidden rounded-3xl p-6 shadow-[0_24px_50px_-20px_rgba(6,60,44,0.55)] md:p-7" style="background: radial-gradient(560px 300px at 88% -30%, rgba(110,231,183,.38), transparent 62%), radial-gradient(460px 280px at 8% 130%, rgba(45,212,191,.30), transparent 60%), conic-gradient(from 210deg at 78% 20%, rgba(167,243,208,.16), transparent 22%, rgba(52,211,153,.20) 38%, transparent 55%, rgba(110,231,183,.12) 72%, transparent 88%), linear-gradient(128deg, #06392a 0%, #0a5c40 38%, #0b7a5c 68%, #10a37a 100%);">
  <div class="pointer-events-none absolute inset-0 opacity-[0.13]" style="background-image: linear-gradient(rgba(255,255,255,.55) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.55) 1px, transparent 1px); background-size: 34px 34px; mask-image: radial-gradient(620px 260px at 82% 0%, black, transparent 70%); -webkit-mask-image: radial-gradient(620px 260px at 82% 0%, black, transparent 70%);"></div>
  <div class="pointer-events-none absolute -right-10 -top-16 h-52 w-52 rotate-12 rounded-[36px] border border-emerald-200/25 bg-gradient-to-br from-emerald-200/15 to-transparent backdrop-blur-[1px]"></div>
  <div class="pointer-events-none absolute right-28 top-10 hidden h-24 w-24 -rotate-12 rounded-[26px] border border-white/15 bg-white/[0.05] md:block"></div>
  <div class="pointer-events-none absolute -bottom-24 right-1/4 h-48 w-48 rounded-full bg-emerald-300/20 blur-3xl"></div>
  <div class="relative flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-xs font-bold uppercase tracking-widest" style="color:rgba(167,243,208,.95);">{{ $eyebrow }}</p>
      <h2 class="mt-2 text-2xl font-extrabold tracking-tight md:text-3xl" style="color:#ffffff; text-shadow: 0 2px 14px rgba(0,0,0,.28);">{{ $title }}</h2>
      <p class="mt-1 text-sm" style="color:rgba(209,250,229,.92);">{{ $subtitle }}</p>
    </div>
    @if (trim($slot))
      <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
  </div>
</div>
