@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            About Marina Traders
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            Your Trusted Partner for
            <span class="text-blue-300">Japanese Used Cars</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Based in Japan since day one. We source, inspect, and export quality used vehicles to buyers across the globe.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-4">
                    Our Story
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                    How We Got Here
                </h2>
                <div class="space-y-5 text-gray-600 leading-relaxed text-lg">
                    <p>
                        Marina Traders started with a simple idea: make it easy for overseas buyers to get quality Japanese used cars without the guesswork. We set up operations right here in Japan, close to the country's biggest auction houses and vehicle yards, so we could do what most exporters cannot. See every car in person before it ships.
                    </p>
                    <p>
                        Over the years, that hands on approach built something bigger than a business. Buyers in Pakistan, the UK, Kenya, the UAE, the Philippines, Thailand, and dozens of other countries kept coming back because they knew what to expect from us. The car matches the listing. The price matches the quote. The documents show up on time.
                    </p>
                    <p>
                        Today, our team in Japan handles everything from auction bidding and vehicle sourcing to quality checks, export paperwork, and shipping logistics. We have shipped thousands of vehicles to over 50 countries, and most of our business still comes from repeat buyers and referrals. That says more about how we work than any number on a page.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 lg:gap-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl p-6 lg:p-8 text-white shadow-xl shadow-blue-500/20">
                    <div class="text-4xl lg:text-5xl font-bold mb-2">15+</div>
                    <p class="text-blue-100 font-medium">Years in Japan's Auto Export Industry</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl p-6 lg:p-8 text-white shadow-xl shadow-green-500/20 mt-8">
                    <div class="text-4xl lg:text-5xl font-bold mb-2">50K+</div>
                    <p class="text-green-100 font-medium">Vehicles Sourced and Inspected</p>
                </div>
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-3xl p-6 lg:p-8 text-white shadow-xl shadow-amber-500/20">
                    <div class="text-4xl lg:text-5xl font-bold mb-2">100K+</div>
                    <p class="text-amber-100 font-medium">Happy Buyers Worldwide</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-3xl p-6 lg:p-8 text-white shadow-xl shadow-purple-500/20 mt-8">
                    <div class="text-4xl lg:text-5xl font-bold mb-2">98%</div>
                    <p class="text-purple-100 font-medium">Buyer Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-4">
                What We Stand For
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                How We Do Business
            </h2>
            <p class="text-lg text-gray-600">
                These are not slogans on a wall. They are how our team operates every day at our Japan facility.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Straight Talk</h3>
                <p class="text-gray-600 leading-relaxed">
                    We tell you what a car is worth and what it is not. If a vehicle has issues, you hear about it before you buy, not after. Our inspection reports hold nothing back because trust is not built on surprises.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mb-6 shadow-lg shadow-green-500/30">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Buyers Come First</h3>
                <p class="text-gray-600 leading-relaxed">
                    Every decision we make starts with one question: does this make things better for the buyer? That is why we invested in our own inspection yard, hired bilingual staff, and built a support system that works across time zones.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-6 shadow-lg shadow-amber-500/30">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Always Getting Better</h3>
                <p class="text-gray-600 leading-relaxed">
                    We track every shipment, every customer question, every hiccup. When something can be faster or smoother, we fix it. Our process today is sharper than it was last year, and next year it will be better still.
                </p>
            </div>
        </div>
    </div>
</section>
{{--
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-4">
                Our Team
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Meet the Experts
            </h2>
            <p class="text-lg text-gray-600">
                A passionate team dedicated to transforming car trading.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @php
            $team = [
                ['name' => 'Alex Johnson', 'role' => 'Founder & CEO', 'initials' => 'AJ', 'color' => 'from-blue-500 to-indigo-600'],
                ['name' => 'Sarah Mitchell', 'role' => 'Head of Operations', 'initials' => 'SM', 'color' => 'from-pink-500 to-rose-600'],
                ['name' => 'David Chen', 'role' => 'Chief Technology Officer', 'initials' => 'DC', 'color' => 'from-emerald-500 to-teal-600'],
                ['name' => 'Priya Sharma', 'role' => 'Customer Success Lead', 'initials' => 'PS', 'color' => 'from-amber-500 to-orange-600'],
            ];
            @endphp
            @foreach($team as $member)
                <div class="text-center group">
                    <div class="w-32 h-32 mx-auto rounded-full bg-gradient-to-br {{ $member['color'] }} flex items-center justify-center text-white text-4xl font-bold mb-5 shadow-xl group-hover:scale-105 group-hover:shadow-2xl transition-all duration-300">
                        {{ $member['initials'] }}
                    </div>
                    <h4 class="font-bold text-lg text-gray-900 mb-1">{{ $member['name'] }}</h4>
                    <p class="text-gray-500 text-sm">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
--}}
<section class="py-16 lg:py-20 bg-gradient-to-br from-blue-600 to-indigo-700 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white -mr-32 -mt-32 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-white -ml-32 -mb-32 blur-3xl"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
            Ready to Get Started?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Browse our inventory of Japanese used cars or talk to our team about sourcing the exact car you need.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Browse Cars
            </a>
           
        </div>
    </div>
</section>
@endsection
