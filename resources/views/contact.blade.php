@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-6">
    <div class="grid lg:grid-cols-3 gap-16">
        <div class="lg:col-span-1 space-y-12">
            <div>
                <h2 class="text-5xl font-black text-stone-900 uppercase italic tracking-tighter leading-none mb-6">
                    Let's <br><span class="text-[#5b6236]">Connect.</span>
                </h2>
                <p class="text-stone-400 font-bold italic">"Satu langkah kecilmu, satu harapan besar bagi sesama."</p>
            </div>

            <div class="space-y-6">
                <div class="p-8 bg-white rounded-[40px] border border-stone-100 shadow-lg flex items-center gap-6 group hover:border-[#5b6236] transition-colors">
                    <div class="w-14 h-14 bg-[#5b6236]/10 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-[#5b6236] group-hover:text-white transition-all">📍</div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-stone-400">Kantor Pusat</p>
                        <p class="font-bold text-stone-800">Jakarta Selatan, Indonesia</p>
                    </div>
                </div>
                <div class="p-8 bg-white rounded-[40px] border border-stone-100 shadow-lg flex items-center gap-6 group hover:border-[#5b6236] transition-colors">
                    <div class="w-14 h-14 bg-[#5b6236]/10 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-[#5b6236] group-hover:text-white transition-all">📧</div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-stone-400">Email Support</p>
                        <p class="font-bold text-stone-800">support@visoulgive.com</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[55px] border border-stone-100 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.15)] flex flex-col h-[650px] overflow-hidden">
                <div class="p-8 bg-stone-900 text-white flex items-center justify-between border-b-4 border-[#5b6236]">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#a4ad8a] rounded-full flex items-center justify-center text-stone-900 font-black">A</div>
                        <div>
                            <h3 class="font-black uppercase italic tracking-widest text-sm">Admin Support</h3>
                            <p class="text-[9px] text-[#a4ad8a] font-bold uppercase mt-1">Sistem Chat Aktif</p>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-10 bg-stone-50 space-y-6" id="chatScroll">
                    @forelse($messages as $msg)
                        <div class="flex {{ $msg->sender == 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%] p-5 rounded-[30px] {{ $msg->sender == 'user' ? 'bg-[#5b6236] text-white shadow-xl shadow-[#5b6236]/20' : 'bg-white border border-stone-100 text-stone-800' }}">
                                <p class="text-xs font-bold leading-relaxed">{{ $msg->message }}</p>
                                <span class="text-[8px] opacity-50 font-black uppercase mt-2 block">{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-stone-300 font-bold italic py-20 uppercase tracking-widest text-xs">Mulai percakapan dengan admin...</p>
                    @endforelse
                </div>

                <form action="{{ route('chat.send') }}" method="POST" class="p-8 bg-white border-t border-stone-100 flex gap-4">
                    @csrf
                    <input type="text" name="message" required placeholder="Ketik pesan Anda di sini..." class="flex-1 px-8 py-5 bg-stone-50 rounded-2xl outline-none font-bold text-sm border-none focus:ring-2 focus:ring-[#5b6236]/20 transition-all">
                    <button class="bg-stone-900 hover:bg-[#5b6236] text-white px-10 rounded-2xl font-black uppercase text-xs tracking-widest transition-all">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection