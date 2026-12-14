@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            Frequently Asked Questions
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            Everything You Need to Know
            <span class="text-blue-300">About Buying from Japan</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Answers to the questions our buyers ask most. If you do not find what you are looking for, our team is a message away.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
        $faqGroups = [
            [
                'title' => 'General Questions',
                'items' => [
                    ['q' => 'What is Marina Traders?', 'a' => 'Marina Traders is a Japanese used car exporter based in Japan. We source vehicles from Japanese auctions and verified dealers, inspect them at our own facility, and ship them to buyers in over 50 countries worldwide.'],
                    ['q' => 'Can I buy a car from Japan if I live outside of Japan?', 'a' => 'Yes. That is exactly what we do. Most of our buyers are located overseas. We handle the entire process from Japan, including sourcing, inspection, export paperwork, and shipping to your nearest port.'],
                    ['q' => 'Do I need any special license or permit to import a car from Japan?', 'a' => 'Import rules vary by country. Some countries have age restrictions on imported vehicles, and most require specific documentation for customs clearance. We provide guidance for your country and can connect you with local clearing agents who know the process.'],
                    ['q' => 'What languages does your team speak?', 'a' => 'Our team is bilingual in Japanese and English. We also have support staff who can assist in Urdu, Arabic, and Swahili for our buyers in Pakistan, the Middle East, and East Africa.'],
                ],
            ],
            [
                'title' => 'Pricing and Payment',
                'items' => [
                    ['q' => 'What does FOB mean?', 'a' => 'FOB stands for Free on Board. It is the price of the car loaded onto the ship at the Japanese port. It includes the vehicle cost, auction fees, our inspection, and inland transport to the port. Shipping to your destination port and import duties are listed separately in your quote.'],
                    ['q' => 'Are there any hidden fees?', 'a' => 'No. When you request a quote, we give you a full breakdown of every cost: the FOB price, ocean freight, marine insurance, and estimated import duties for your country. What you see is what you pay.'],
                    ['q' => 'What payment methods do you accept?', 'a' => 'We accept bank wire transfers (T/T) in USD, GBP, and JPY. A deposit secures your vehicle, and the balance is due before shipping. We provide a formal invoice and payment receipt for every transaction.'],
                    ['q' => 'Can I finance a car through Marina Traders?', 'a' => 'We do not offer direct financing at this time. However, many of our buyers use local bank loans or financing arrangements in their home country. We can provide any documentation your bank may need.'],
                ],
            ],
            [
                'title' => 'Vehicle Quality and Inspection',
                'items' => [
                    ['q' => 'How do you inspect vehicles?', 'a' => 'Every vehicle goes through our 150 point quality check at our yard in Japan. We inspect the engine, transmission, suspension, body condition, interior, electrics, and undercarriage. You receive a detailed report with photos before you confirm your purchase.'],
                    ['q' => 'What are Japanese auction grades?', 'a' => 'Japanese auto auctions grade vehicles on a scale. Grade 5 means excellent condition with minimal wear. Grade 4.5 is very good. Grade 4 is good with minor cosmetic issues. Grade 3.5 is average. Grade 3 has noticeable wear or minor repairs. We list the auction grade on every vehicle in our inventory so you know what to expect.'],
                    ['q' => 'What is the shaken inspection?', 'a' => 'Shaken is Japan\'s mandatory vehicle roadworthiness inspection. Every car in Japan must pass this government test every two years to stay on the road. This system means Japanese cars are regularly serviced and maintained, which is one reason they hold up so well compared to used cars from other markets.'],
                    ['q' => 'Can I request photos or a video of a specific car?', 'a' => 'Absolutely. If you want more photos or a walkthrough video of any vehicle in our inventory, just reach out to our team. We will record it at our yard and send it to you, usually within 24 hours.'],
                ],
            ],
            [
                'title' => 'Shipping and Delivery',
                'items' => [
                    ['q' => 'How long does shipping take?', 'a' => 'Shipping times depend on your destination. Most shipments take between 3 and 6 weeks from the port in Japan to your nearest port. We will give you an estimated arrival date when your car ships and send tracking updates along the way.'],
                    ['q' => 'What is the difference between RoRo and container shipping?', 'a' => 'RoRo (Roll on, Roll off) means your car is driven onto the ship and parked on the cargo deck. It is the most affordable option for single vehicles. Container shipping places your car inside a sealed shipping container, which offers more protection and lets you ship personal items or spare parts alongside the vehicle. We help you pick the best option for your destination and budget.'],
                    ['q' => 'Is my car insured during shipping?', 'a' => 'Yes. Every vehicle we ship is covered by marine transit insurance from the port in Japan until it arrives at the destination port.'],
                    ['q' => 'What documents will I receive for customs clearance?', 'a' => 'You will receive the original Japanese Export Certificate, the Bill of Lading, the commercial invoice, and the packing list. For some countries, we also provide a pre shipment inspection certificate. All documents are sent to you before or when the ship arrives so you can start the clearance process without delays.'],
                ],
            ],
            [
                'title' => 'After Purchase',
                'items' => [
                    ['q' => 'What happens after my car arrives at the destination port?', 'a' => 'Once the ship docks, your clearing agent (or you) handles customs clearance using the documents we provided. We stay in contact throughout the process and can help troubleshoot any issues with customs or port authorities.'],
                    ['q' => 'Do you offer any warranty?', 'a' => 'Because we export vehicles internationally, traditional warranties are difficult to provide across different countries. However, our detailed 150 point inspection report and full photo documentation give you a clear picture of the vehicle\'s condition before it ships. If a vehicle does not match its listing or inspection report, we work with you to make it right.'],
                    ['q' => 'Can I return a car?', 'a' => 'Due to the nature of international shipping, we do not accept returns once a vehicle has shipped. That is why we invest heavily in our inspection process and give you full documentation and photos before you confirm your order. If you have concerns about a vehicle, raise them before shipping and we will address them.'],
                ],
            ],
        ];
        @endphp

        <div class="space-y-12">
            @foreach($faqGroups as $groupIndex => $group)
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-5 flex items-center gap-3">
                        <span class="w-1.5 h-7 rounded-full bg-gradient-to-b from-blue-500 to-indigo-600"></span>
                        {{ $group['title'] }}
                    </h2>
                    <div class="space-y-3" x-data="{ open: null }">
                        @foreach($group['items'] as $i => $item)
                            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                                <button @click="open = (open === {{ $i }} ? null : {{ $i }})"
                                        class="w-full flex items-center justify-between gap-4 text-left px-6 py-5 hover:bg-gray-50 transition">
                                    <span class="font-semibold text-gray-900">{{ $item['q'] }}</span>
                                    <svg class="w-5 h-5 text-blue-600 shrink-0 transition-transform duration-300" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open === {{ $i }}" x-cloak>
                                    <p class="px-6 pb-5 text-gray-600 leading-relaxed">{{ $item['a'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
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
            Still Have Questions?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Our team is here to help. Reach out by email, phone, or live chat and we will get back to you quickly.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Contact Us
            </a>
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all duration-300">
                Start Browsing Cars
            </a>
        </div>
    </div>
</section>
@endsection
