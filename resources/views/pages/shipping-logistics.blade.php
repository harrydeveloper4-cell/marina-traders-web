@extends('layouts.app')

@section('title', 'Shipping & Logistics')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            Shipping &amp; Logistics
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            We Ship Japanese Cars
            <span class="text-blue-300">Worldwide</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            From our yard in Japan to your nearest port. We handle the paperwork, the shipping, and the insurance so your car arrives safely.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Two Ways to Ship Your Car from Japan
            </h2>
            <p class="text-lg text-gray-600">
                Every vehicle we sell ships from major Japanese ports including Yokohama, Nagoya, Osaka, and Moji. We work with established shipping lines to offer reliable schedules and competitive rates to ports across Africa, the Middle East, South Asia, Southeast Asia, Europe, Oceania, and the Caribbean.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-gray-50 rounded-3xl border border-gray-100 p-8 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17V7a1 1 0 011-1h9v11M13 9h4l4 4v4h-2M3 17h1m4 0h8m4 0h1M6 17a2 2 0 104 0m6 0a2 2 0 104 0"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">RoRo Shipping (Roll on, Roll off)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Your car is driven directly onto the cargo ship and secured on the vehicle deck. RoRo is the most common and affordable way to ship a single vehicle from Japan. It is available to most major ports around the world.
                </p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Best for:</span>
                        <span class="text-gray-600">Single vehicles, budget friendly shipping</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Typical cost:</span>
                        <span class="text-gray-600">Lower than container rates</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Protection:</span>
                        <span class="text-gray-600">Vehicle is secured on deck, exposed to sea air but not weather</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Availability:</span>
                        <span class="text-gray-600">Regular sailings to most major ports</span>
                    </li>
                </ul>
            </div>

            <div class="bg-gray-50 rounded-3xl border border-gray-100 p-8 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mb-6 shadow-lg shadow-indigo-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Container Shipping (20ft or 40ft)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Your car is loaded into a sealed steel shipping container. Container shipping offers more protection from the elements and lets you ship spare parts, tires, or personal items alongside the vehicle. A 40ft container can fit two vehicles.
                </p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Best for:</span>
                        <span class="text-gray-600">High value vehicles, shipping multiple cars, sending parts or accessories</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Typical cost:</span>
                        <span class="text-gray-600">Higher than RoRo, but more protection</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Protection:</span>
                        <span class="text-gray-600">Fully enclosed, sealed container</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="font-semibold text-gray-900 w-28 shrink-0">Availability:</span>
                        <span class="text-gray-600">Flexible scheduling, works with most global ports</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                How Long Does Shipping Take?
            </h2>
            <p class="text-lg text-gray-600">
                Shipping times depend on the destination port and the vessel schedule. Here are typical transit times from Japanese ports:
            </p>
        </div>

        @php
        $timelines = [
            ['East Africa (Mombasa, Dar es Salaam)', '4 to 5 weeks'],
            ['Southern Africa (Durban, Maputo)', '5 to 6 weeks'],
            ['West Africa (Lagos, Tema)', '6 to 7 weeks'],
            ['Pakistan (Karachi)', '2 to 3 weeks'],
            ['UAE (Dubai, Sharjah)', '3 to 4 weeks'],
            ['United Kingdom (Bristol, Tilbury)', '5 to 6 weeks'],
            ['Southeast Asia (Manila, Bangkok)', '1 to 2 weeks'],
            ['Oceania (Sydney, Auckland)', '2 to 3 weeks'],
            ['Caribbean (Kingston, Port of Spain)', '6 to 8 weeks'],
        ];
        @endphp

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <th class="px-6 py-4 font-semibold text-sm">Destination Region</th>
                        <th class="px-6 py-4 font-semibold text-sm text-right">Estimated Transit Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($timelines as $row)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-800">{{ $row[0] }}</td>
                            <td class="px-6 py-4 text-gray-600 text-right font-medium">{{ $row[1] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-sm text-gray-500 mt-4">
            Transit times are estimates and may vary depending on vessel schedules, port congestion, and weather conditions.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Complete Export Documentation from Japan
            </h2>
            <p class="text-lg text-gray-600">
                We handle all export paperwork from the Japan side. When your vehicle ships, you receive a full set of documents for customs clearance at your destination port:
            </p>
        </div>

        @php
        $documents = [
            ['title' => 'Japanese Export Certificate', 'desc' => 'Issued by Japan Customs after the vehicle is deregistered. This is the most important document for importing a Japanese car. It confirms the vehicle\'s identity, specifications, and legal export status.'],
            ['title' => 'Bill of Lading (B/L)', 'desc' => 'Your proof of shipment. It lists the vehicle details, the shipping vessel, the departure and arrival ports, and the consignee (you). Your clearing agent needs the original to release the car from the port.'],
            ['title' => 'Commercial Invoice', 'desc' => 'A detailed invoice showing the vehicle price, FOB value, and transaction details. Required by customs in most countries to calculate import duties and taxes.'],
            ['title' => 'Packing List', 'desc' => 'Lists exactly what is being shipped: the vehicle plus any accessories or spare parts included in the container. Required for container shipments.'],
            ['title' => 'Pre Shipment Inspection Certificate (where required)', 'desc' => 'Some countries (particularly in Africa) require a pre shipment inspection before the vehicle can be exported. We coordinate this with approved inspection agencies in Japan so there are no delays.'],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($documents as $index => $doc)
                <div class="bg-gray-50 rounded-2xl border border-gray-100 p-6 shadow-sm flex gap-5 {{ $loop->last ? 'md:col-span-2' : '' }}">
                    <div class="w-12 h-12 shrink-0 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ $doc['title'] }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $doc['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mb-6 shadow-lg shadow-green-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Every Shipment Is Insured</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    All vehicles shipped through Marina Traders are covered by marine transit insurance. This covers damage from loading, rough seas, and unloading at the destination port. The policy runs from the moment your car leaves our yard in Japan until it reaches the destination port.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    If you need additional coverage beyond the standard marine policy, we can arrange extended insurance through our partner providers.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-6 shadow-lg shadow-amber-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Track Your Shipment</h2>
                <p class="text-gray-600 leading-relaxed">
                    Once your car is loaded and the vessel departs, we send you the vessel name, voyage number, and estimated arrival date. You can track the ship in real time using public vessel tracking tools, and our team sends updates at key milestones: departure from Japan, any transshipment ports, and arrival at your destination.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-20 bg-gradient-to-br from-blue-600 to-indigo-700 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white -mr-32 -mt-32 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-white -ml-32 -mb-32 blur-3xl"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
            Ready to Ship?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Browse our inventory, pick your car, and we will handle the rest. Or contact us for a shipping quote to your port.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Browse Cars
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all duration-300">
                Get a Shipping Quote
            </a>
        </div>
    </div>
</section>
@endsection
