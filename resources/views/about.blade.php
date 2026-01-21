@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-20 px-6">
    <div class="grid lg:grid-cols-2 gap-20 items-center mb-32">
        <div class="space-y-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#5b6236]/10 rounded-full">
                <span class="w-2 h-2 rounded-full bg-[#5b6236]"></span>
                <span class="text-[#5b6236] text-[10px] font-black uppercase tracking-[0.3em]">Misi Kami</span>
            </div>
            <h1 class="text-6xl md:text-7xl font-black text-stone-900 uppercase italic tracking-tighter leading-[0.9]">
                Transparansi <br><span class="text-[#6b7442]">Kemanusiaan.</span>
            </h1>
            <p class="text-xl text-stone-500 font-medium italic leading-relaxed">
                "Satu langkah kecilmu, satu harapan besar bagi sesama." Kami hadir untuk memastikan setiap butir kebaikan Anda terlacak dengan aman hingga ke tujuan.
            </p>
        </div>
        <div class="relative">
            <div class="absolute -inset-6 bg-[#5b6236]/5 rounded-[60px] blur-3xl"></div>
            <div class="relative h-[500px] rounded-[60px] overflow-hidden shadow-2xl border-8 border-white">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-12">
        @foreach(['Akurat', 'Transparan', 'Terukur'] as $value)
        <div class="p-10 bg-white rounded-[45px] border border-stone-100 shadow-xl hover:shadow-2xl transition-all group">
            <div class="w-14 h-14 bg-[#5b6236] rounded-2xl mb-6 flex items-center justify-center text-white text-2xl group-hover:rotate-12 transition-transform shadow-lg shadow-[#5b6236]/30">
                {{ substr($value, 0, 1) }}
            </div>
            <h3 class="text-2xl font-black text-stone-900 uppercase italic mb-4">{{ $value }}</h3>
            <p class="text-stone-400 font-bold text-sm italic leading-relaxed">Sistem logistik yang memastikan distribusi bantuan berjalan tanpa celah.</p>
        </div>
        @endforeach
    </div>
</div>
@endsection