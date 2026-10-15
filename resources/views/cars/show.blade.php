@extends('layouts.app')

@section('title', ($car->make ?? 'Car') . ' ' . ($car->model ?? 'Details'))

@section('content')
<div class="bg-gray-50" x-data="{ openInquiryModal: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <a href="{{ route('cars.index') }}" class="hover:text-blue-600 transition">Cars</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-gray-900 font-medium">{{ $car->make ?? 'Make' }} {{ $car->model ?? 'Model' }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="aspect-[16/10] bg-gray-100 overflow-hidden relative">
                        @php
                        $images = $car->images ?? collect();
                        $primary = $car->primaryImage->image_path ?? null;
                        if ($primary) {
                            $primaryUrl = str_starts_with($primary, 'http') ? $primary : asset('storage/' . $primary);
                        } else {
                            $primaryUrl = null;
                        }
                        @endphp
                        @if($primaryUrl)
                            <img id="mainImage" src="{{ $primaryUrl }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <svg class="w-32 h-32 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 flex gap-2">
                            @if($car->featured ?? false)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-amber-500 text-white shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    Featured
                                </span>
                            @endif
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-500 text-white shadow-sm">
                                {{ ucfirst($car->status ?? 'Available') }}
                            </span>
                        </div>
                    </div>

                    @if($images && count($images) > 0)
                    <div class="p-4 border-t border-gray-100">
                        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3">
                            @foreach($images as $index => $image)
                                @php
                                $imgUrl = str_starts_with($image->image_path, 'http') ? $image->image_path : asset('storage/' . $image->image_path);
                                @endphp
                                <button type="button" onclick="document.getElementById('mainImage').src = '{{ $imgUrl }}'" class="aspect-square rounded-lg overflow-hidden border-2 border-transparent hover:border-blue-500 focus:border-blue-500 transition bg-gray-50 focus:outline-none">
                                    <img src="{{ $imgUrl }}" alt="Image {{ $index + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                            @for($i = count($images); $i < 6; $i++)
                                <div class="aspect-square rounded-lg bg-gray-100 border border-dashed border-gray-200 flex items-center justify-center">
                                    <span class="text-xs text-gray-400">{{ $i + 1 }}</span>
                                </div>
                            @endfor
                        </div>
                    </div>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">
                                {{ $car->year ?? 2023 }} {{ $car->make ?? 'Make' }} {{ $car->model ?? 'Model' }}
                            </h1>
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    {{ $car->views ?? 0 }} views
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    Listed recently
                                </span>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="text-4xl font-bold text-blue-600">${{ number_format($car->price ?? 0, 2) }}</p>
                            <p class="text-sm text-gray-500 mt-1">or best offer</p>
                        </div>
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Vehicle Specifications
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Year</p>
                                <p class="font-bold text-gray-900">{{ $car->year ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Mileage</p>
                                <p class="font-bold text-gray-900">{{ number_format($car->mileage ?? 0) }} km</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Fuel Type</p>
                                <p class="font-bold text-gray-900">{{ $car->fuel_type ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Transmission</p>
                                <p class="font-bold text-gray-900">{{ $car->transmission ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Color</p>
                                <p class="font-bold text-gray-900">{{ $car->color ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Make</p>
                                <p class="font-bold text-gray-900">{{ $car->make ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                        Description
                    </h2>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $car->description ?? 'This is a beautiful car in excellent condition. Well maintained with regular servicing up to date. Features include modern infotainment system, comfortable leather seats, advanced safety features, and great fuel efficiency. Perfect for both city driving and long trips. Contact the seller for more details or to schedule a test drive.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                    @php
                    $seller = $car->seller ?? new class { public $name = 'John Seller'; public $email = 'seller@example.com'; public $phone = '+1 (555) 123-4567'; public function isSeller() { return true; } };
                    @endphp
                    <h3 class="font-bold text-lg text-gray-900 mb-5">Seller Information</h3>
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xl">
                        {{ strtoupper(substr($seller->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900">{{ $seller->name }}</p>
                            @if($seller->isSeller())
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-600 mt-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Verified Seller
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4 mb-6">
                        <a href="mailto:{{ $seller->email }}" class="flex items-center gap-3 text-sm text-gray-700 hover:text-blue-600 transition">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="truncate">{{ $seller->email }}</span>
                        </a>
                        <a href="tel:{{ $seller->phone }}" class="flex items-center gap-3 text-sm text-gray-700 hover:text-blue-600 transition">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <span>{{ $seller->phone }}</span>
                        </a>
                    </div>

                    <div class="space-y-3">
                        <!-- Main Form -->
                        <form id="inquiryForm" method="POST" action="{{ route('buyer.orders.store') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id ?? 1 }}">
                            <input type="hidden" name="seller_id" value="{{ $car->user_id ?? 1 }}">
                            <input type="hidden" name="price_at_purchase" value="{{ $car->price ?? 0 }}">
                            
                            <!-- Hidden inputs jo modal se fill hokar submit honge -->
                            <input type="hidden" name="number" id="modal_number">
                            <input type="hidden" name="offer" id="modal_offer">
                            <input type="hidden" name="message" id="modal_message">

                            <button type="button" @click="openInquiryModal = true" class="w-full px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 transition-all duration-300 flex items-center justify-center gap-2">
                                Send Inquiry
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Secure Transaction</h4>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Your purchase is protected by our secure payment system and buyer guarantee program.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP / MODAL -->
    <div x-show="openInquiryModal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl relative" @click.away="openInquiryModal = false">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Send Car Inquiry</h3>
                <button type="button" @click="openInquiryModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" id="popup_number" placeholder="+1 (555) 000-0000" class="w-full rounded-xl border-gray-300 border px-4 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Offer Amount ($)</label>
                    <input type="number" id="popup_offer" value="{{ $car->price ?? 0 }}" class="w-full rounded-xl border-gray-300 border px-4 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea id="popup_message" rows="4" placeholder="I am interested in this car..." class="w-full rounded-xl border-gray-300 border px-4 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="openInquiryModal = false" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="button" onclick="submitInquiryForm()" class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition shadow-md">Submit Inquiry</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function submitInquiryForm() {
    // Popup fields ki values ko main form ke hidden inputs mein assign karna
    document.getElementById('modal_number').value = document.getElementById('popup_number').value;
    document.getElementById('modal_offer').value = document.getElementById('popup_offer').value;
    document.getElementById('modal_message').value = document.getElementById('popup_message').value;

    // Main form submit kar dena
    document.getElementById('inquiryForm').submit();
}
</script>
@endsection