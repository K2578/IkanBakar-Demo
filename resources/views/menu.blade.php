@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <div class="pt-28 pb-20 bg-gradient-to-br from-gray-50 via-orange-50/30 to-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="text-center mb-12">
                <span class="text-orange-600 font-semibold tracking-widest uppercase text-sm">Pilihan Terbaik</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mt-2 mb-4">
                    <i class="fas fa-fire text-orange-600 mr-2"></i>Menu Ikan Bakar
                </h1>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Nikmati kelezatan ikan bakar bumbu autentik yang dipanggang dengan arang pilihan.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-10 flex flex-col md:flex-row gap-4 items-center">
                <div class="relative flex-1 w-full">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="searchMenu" placeholder="Cari menu favorit Anda..."
                        class="w-full pl-11 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 transition-all">
                </div>
                <div class="w-full md:w-48">
                    <select id="statusFilter"
                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-orange-500 transition-all text-gray-600 font-medium">
                        <option value="">Semua Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div id="menuGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse (\App\Models\Menu::all() as $menu)
                    <div class="menu-item group bg-white rounded-[2rem] p-4 border border-transparent hover:border-orange-100 hover:shadow-[0_20px_40px_-15px_rgba(255,115,36,0.15)] transition-all duration-500 flex flex-col h-full relative"
                        data-name="{{ strtolower($menu->name) }}" data-status="{{ $menu->status }}">
                        
                        <div class="relative overflow-hidden rounded-[1.5rem] h-56 mb-6 shadow-inner bg-gray-100">
                            <img src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset($menu->image) }}"
                                alt="{{ $menu->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000 ease-out">
                            
                            <div class="absolute top-4 right-4">
                                <span class="backdrop-blur-xl px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest shadow-xl
                                    {{ $menu->status == 'Tersedia' ? 'bg-white/80 text-green-600' : 'bg-red-500/90 text-white' }}">
                                    {{ $menu->status }}
                                </span>
                            </div>
                        </div>

                        <div class="px-2 flex flex-col flex-grow">
                            <h3 class="text-2xl font-extrabold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors tracking-tight">
                                {{ $menu->name }}
                            </h3>
                            <p class="text-gray-400 text-sm leading-relaxed mb-6 line-clamp-2 font-medium flex-grow">
                                {{ $menu->description }}
                            </p>

                            <div class="mt-auto">
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex flex-col">
                                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-0.5">Harga</p>
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-orange-500 font-bold text-sm">Rp</span>
                                            <span class="text-2xl font-black text-gray-900 tracking-tighter">
                                                {{ number_format($menu->price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($menu->status == 'Tersedia')
                                    <div class="flex items-center gap-2 bg-gray-50 p-1.5 rounded-xl border border-gray-100">
                                        <button onclick="updateQuantity(this, -1)" 
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-gray-500 hover:text-red-500 active:scale-90 transition-all border border-gray-100">
                                            <i class="fas fa-minus text-[10px]"></i>
                                        </button>
                                        
                                        <input type="number" value="1" min="1" readonly
                                            class="w-8 text-center bg-transparent border-none focus:ring-0 font-black text-gray-800 p-0 text-base quantity-input">
                                        
                                        <button onclick="updateQuantity(this, 1)" 
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-gray-500 hover:text-orange-600 active:scale-90 transition-all border border-gray-100">
                                            <i class="fas fa-plus text-[10px]"></i>
                                        </button>
                                    </div>
                                    @endif
                                </div>

                                @if ($menu->status == 'Tersedia')
                                    <button onclick="addToCart(this, '{{ $menu->id }}', '{{ $menu->name }}', {{ $menu->price }})"
                                        class="w-full bg-gray-900 hover:bg-orange-600 text-white py-4 rounded-[1.2rem] font-bold transition-all duration-300 flex items-center justify-center gap-2 shadow-lg hover:shadow-orange-200">
                                        <i class="fas fa-shopping-basket text-sm"></i>
                                        <span class="text-sm tracking-wide">Add to Cart</span>
                                    </button>
                                @else
                                    <button disabled
                                        class="w-full bg-gray-100 text-gray-400 py-4 rounded-[1.2rem] font-bold cursor-not-allowed flex items-center justify-center gap-2 text-sm">
                                        <i class="fas fa-box-open"></i> Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-gray-100">
                        <i class="fas fa-utensils text-4xl text-gray-200 mb-4"></i>
                        <p class="text-gray-500 text-lg font-medium">Belum ada menu yang tersedia</p>
                    </div>
                @endforelse
            </div>

            <div id="noResults" class="hidden text-center py-20">
                <i class="fas fa-search text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-500 text-xl font-medium font-sans">Ups! Menu tidak ditemukan</p>
                <button onclick="resetFilters()" class="mt-4 text-orange-600 font-bold hover:underline font-sans uppercase text-xs tracking-widest">Lihat semua menu</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchMenu');
            const statusFilter = document.getElementById('statusFilter');
            const menuItems = document.querySelectorAll('.menu-item');
            const noResults = document.getElementById('noResults');
            const menuGrid = document.getElementById('menuGrid');

            function filterMenus() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                let visibleCount = 0;

                menuItems.forEach(item => {
                    const name = item.dataset.name;
                    const status = item.dataset.status;
                    const matchesSearch = name.includes(searchTerm);
                    const matchesStatus = !statusValue || status === statusValue;

                    if (matchesSearch && matchesStatus) {
                        item.style.display = 'flex';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (visibleCount === 0) {
                    menuGrid.classList.add('hidden');
                    noResults.classList.remove('hidden');
                } else {
                    menuGrid.classList.remove('hidden');
                    noResults.classList.add('hidden');
                }
            }

            window.updateQuantity = function(btn, change) {
                const input = btn.parentNode.querySelector('.quantity-input');
                let newValue = parseInt(input.value) + change;
                if (newValue < 1) newValue = 1;
                input.value = newValue;

                // Visual Feedback
                input.style.transform = "scale(1.2)";
                input.style.color = "#ea580c";
                setTimeout(() => {
                    input.style.transform = "scale(1)";
                    input.style.color = "#1f2937";
                }, 150);
            };

            const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

            window.addToCart = async function(btn, id, name, price) {
                if (!isLoggedIn) {
                    alert('Silakan login terlebih dahulu.');
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                const quantityInput = btn.closest('.menu-item').querySelector('.quantity-input');
                const quantity = parseInt(quantityInput.value);
                const total = price * quantity;

                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-circle-notch animate-spin text-sm"></i>';
                btn.disabled = true;
                
                try {
                    const response = await fetch("{{ route('user.cart.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            menu_id: id,
                            quantity: quantity
                        })
                    });

                    if (response.ok) {
                        alert('Menu telah ditambahkan ke keranjang');
                        if(quantityInput) quantityInput.value = 1;
                    } else {
                         const data = await response.json();
                         alert('Gagal: ' + (data.message || 'Terjadi kesalahan'));
                    }
                } catch (error) {
                    console.error(error);
                    alert('Gagal menghubungi server. Pastikan Anda terhubung ke internet.');
                } finally {
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }
            };

            window.resetFilters = function() {
                searchInput.value = '';
                statusFilter.value = '';
                filterMenus();
            }

            searchInput.addEventListener('input', filterMenus);
            statusFilter.addEventListener('change', filterMenus);
        });
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }

        .quantity-input {
            transition: all 0.2s ease;
        }
    </style>
@endsection