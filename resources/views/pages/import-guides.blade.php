@extends('layouts.app')

@section('title', 'Country Import Guides')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            Import Guides by Country
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            How to Import a Japanese Car
            <span class="text-blue-300">to Your Country</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Every country has different rules for importing used vehicles. We have put together guides for our most popular destinations so you know exactly what to expect before you buy.
        </p>
    </div>
</section>

@php
$regions = [
    'South Asia' => [
        [
            'country' => 'Pakistan',
            'intro' => 'Pakistan is one of the largest markets for Japanese used cars, and Marina Traders has been shipping to Karachi for years. Pakistani buyers favor compact sedans, hatchbacks, and small SUVs from Toyota, Honda, and Suzuki because of their fuel efficiency and parts availability.',
            'rules' => [
                'Vehicles must be no older than 3 years from the date of manufacture for personal use imports',
                'Commercial importers may have different age restrictions under the Trade Policy',
                'Right hand drive vehicles are allowed (Japan drives on the left, like Pakistan)',
                'Import duty, sales tax, and additional customs duty apply based on engine capacity',
                'Customs clearance is handled at Karachi Port (Port Qasim or KPT)',
                'Original Japanese Export Certificate and Bill of Lading are required',
                'Radiation inspection certificate may be required for vehicles from certain Japanese prefectures',
            ],
            'provides' => 'We handle everything from Japan: sourcing, inspection, export documentation, and shipping to Karachi. Our team is familiar with Pakistani customs requirements and can guide you through the clearance process. We also connect you with reliable clearing agents in Karachi if you need local support.',
            'models' => 'Toyota Corolla, Toyota Vitz/Yaris, Honda Civic, Honda City, Suzuki Alto, Suzuki Wagon R, Toyota Passo, Daihatsu Mira',
        ],
        [
            'country' => 'Sri Lanka',
            'intro' => 'Sri Lanka has a strong demand for fuel efficient Japanese vehicles, particularly hybrids and small cars. Import regulations and taxes are managed by Sri Lanka Customs and the Department of Motor Traffic.',
            'rules' => [
                'Age limit: vehicles must generally be under 4 years old',
                'Heavy import duties and excise taxes apply, especially on higher engine capacities',
                'Hybrid and electric vehicles may qualify for reduced duty rates',
                'Right hand drive vehicles are permitted',
                'Pre shipment inspection is required',
                'Vehicles must meet emission standards set by the Sri Lanka Standards Institution',
            ],
            'provides' => 'Full export documentation and shipping to Colombo Port. We coordinate pre shipment inspection in Japan and provide all documents needed for Sri Lankan customs clearance.',
            'models' => 'Toyota Aqua, Toyota Prius, Honda Fit Hybrid, Suzuki Wagon R, Nissan Note, Mazda Demio',
        ],
    ],
    'Africa' => [
        [
            'country' => 'Kenya',
            'intro' => 'Kenya is one of the top destinations for Japanese used cars in Africa. The country\'s right hand drive roads and well established parts network make Japanese vehicles a natural fit. Mombasa is the primary port of entry for imported cars.',
            'rules' => [
                'Maximum vehicle age: 8 years from the date of first registration',
                'Must meet KEBS (Kenya Bureau of Standards) import standards',
                'Pre shipment inspection by JEVIC or QISJ is mandatory in Japan',
                'Import duty: 25% of CIF value, plus excise duty and VAT',
                'Right hand drive vehicles are permitted',
                'NTSA (National Transport and Safety Authority) registration required after clearance',
            ],
            'provides' => 'We coordinate the JEVIC or QISJ inspection in Japan, handle all export paperwork, and ship to Mombasa Port. Our team can connect you with trusted clearing agents in Mombasa and Nairobi.',
            'models' => 'Toyota Hilux, Toyota Land Cruiser, Nissan X-Trail, Mazda Demio, Subaru Forester, Toyota Probox, Nissan Note',
        ],
        [
            'country' => 'Tanzania',
            'intro' => 'Tanzania receives a large volume of Japanese used vehicles through Dar es Salaam port. The Tanzania Bureau of Standards (TBS) oversees vehicle import compliance.',
            'rules' => [
                'Maximum vehicle age: 10 years from the date of manufacture',
                'Pre shipment inspection (CoC from an approved agency) required in Japan',
                'Import duty: 25% of CIF, plus excise duty (varies by engine size) and 18% VAT',
                'Right hand drive vehicles are permitted',
                'Roadworthiness inspection at TBS after arrival',
            ],
            'provides' => 'Complete export documentation, pre shipment inspection coordination, and shipping to Dar es Salaam. We also ship to Zanzibar upon request.',
            'models' => 'Toyota Hilux, Toyota Land Cruiser Prado, Nissan Patrol, Toyota IST, Honda Fit, Suzuki Swift',
        ],
        [
            'country' => 'Uganda',
            'intro' => 'As a landlocked country, most vehicles imported to Uganda arrive through Mombasa (Kenya) or Dar es Salaam (Tanzania) and are transported overland. UNBS (Uganda National Bureau of Standards) manages import compliance.',
            'rules' => [
                'Maximum vehicle age: 15 years from the date of manufacture',
                'Pre shipment inspection required',
                'Import duty, VAT, withholding tax, and infrastructure levy apply',
                'Right hand drive vehicles are permitted',
                'Vehicles must meet Uganda emissions standards',
            ],
            'provides' => 'We ship to Mombasa and can coordinate inland transit to Kampala through our logistics partners. Full export and inspection documentation provided.',
            'models' => 'Toyota Hilux, Toyota RAV4, Nissan X-Trail, Toyota Premio, Subaru Forester',
        ],
        [
            'country' => 'South Africa',
            'intro' => 'South Africa has stricter import rules than most African countries, particularly around used vehicle imports for personal use.',
            'rules' => [
                'Used vehicle imports are generally restricted; personal use imports require a permit from ITAC (International Trade Administration Commission)',
                'Vehicles must comply with SABS (South African Bureau of Standards) safety and emission regulations',
                'Left hand drive vehicles are not permitted for use on South African roads',
                'Import duties and ad valorem taxes apply',
                'Homologation and compliance testing may be required',
            ],
            'provides' => 'We provide full export documentation and shipping to Durban Port. Due to South Africa\'s complex import rules, we strongly recommend working with a licensed South African import agent. We can connect you with experienced contacts.',
            'models' => 'Toyota Hilux, Toyota Land Cruiser, Nissan Navara, Isuzu D-Max',
        ],
    ],
    'Middle East' => [
        [
            'country' => 'United Arab Emirates',
            'intro' => 'The UAE, particularly Dubai and Sharjah, is a major hub for Japanese used cars. Many buyers import for personal use, while dealers import for resale across the GCC and Africa.',
            'rules' => [
                'No strict age limit, but older vehicles may face higher inspection requirements',
                'Left hand drive conversion is required for road registration in the UAE (Japan cars are right hand drive)',
                'Emirates Authority for Standardisation and Metrology (ESMA) compliance required',
                'Import duty: 5% of CIF value',
                'Vehicle must pass RTA (Roads and Transport Authority) technical inspection for registration',
                'Some models are exempt from conversion if used in Free Zones only',
            ],
            'provides' => 'We ship to Jebel Ali, Sharjah, and other UAE ports. Our team provides all export documents. For buyers who need left hand drive conversion, we can recommend trusted workshops in Dubai.',
            'models' => 'Toyota Land Cruiser, Nissan Patrol, Toyota Hilux, Lexus LX, Toyota Prado, Mitsubishi Pajero',
        ],
    ],
    'Europe' => [
        [
            'country' => 'United Kingdom',
            'intro' => 'The UK is a right hand drive country, which makes importing from Japan straightforward from a steering perspective. Japanese performance cars, classic JDM vehicles, and practical daily drivers all have strong followings in the UK market.',
            'rules' => [
                'No age restriction on importing used vehicles',
                'Import duty: 6.5% of vehicle value, plus 20% VAT on the total (value + duty + shipping)',
                'Vehicle must pass an IVA (Individual Vehicle Approval) test or meet MSVA (Motorcycle Single Vehicle Approval) for motorcycles',
                'Vehicles over 40 years old may be exempt from IVA if classified as historic',
                'DVLA registration and UK insurance required before driving on public roads',
                'MOT test required for vehicles over 3 years old',
            ],
            'provides' => 'Complete export documentation and shipping to UK ports (Bristol, Tilbury, Southampton). We provide the Japanese Export Certificate, commercial invoice, and all documents HMRC needs for customs clearance. We can also connect you with UK based import specialists who handle IVA testing and DVLA registration.',
            'models' => 'Nissan Skyline GT-R, Toyota Supra, Mazda MX-5 Miata, Honda Civic Type R, Subaru Impreza WRX STI, Toyota HiAce, Mitsubishi Lancer Evolution',
        ],
    ],
    'Southeast Asia' => [
        [
            'country' => 'Philippines',
            'intro' => 'The Philippines has specific regulations around used vehicle imports that buyers should understand before purchasing.',
            'rules' => [
                'The Philippines generally restricts the import of used vehicles for personal use under Executive Order 156',
                'Exceptions may apply for returning OFWs (Overseas Filipino Workers), diplomats, and certain special economic zones (like the Freeport Zones)',
                'For commercial importers, used trucks, buses, and special purpose vehicles may be allowed under certain conditions',
                'Import duties, excise tax, and 12% VAT apply',
                'Left hand drive conversion may be required depending on the vehicle and its intended use',
            ],
            'provides' => 'We provide full export documentation and shipping to Manila or Cebu. Because Philippine import rules for used vehicles are complex, we recommend consulting with a licensed Philippine customs broker before placing your order. Our team can answer questions about documentation and vehicle eligibility.',
            'models' => 'Toyota HiAce, Mitsubishi L300, Isuzu Elf, Surplus vehicles (trucks and commercial)',
        ],
        [
            'country' => 'Thailand',
            'intro' => 'Thailand has strict used vehicle import restrictions aimed at protecting the domestic auto industry. However, there are specific pathways for certain buyers.',
            'rules' => [
                'Thailand generally prohibits the import of used passenger vehicles',
                'Exceptions may apply for vintage or classic cars (over 80 years old for certain categories), diplomatic vehicles, and certain commercial/industrial vehicles',
                'Heavy import duties and excise taxes apply to any approved import',
                'Right hand drive vehicles are compatible with Thai roads',
                'Thai FDA and Department of Land Transport approvals may be needed',
            ],
            'provides' => 'Due to Thailand\'s restrictive rules on used passenger car imports, we primarily ship commercial vehicles and specialty equipment to Thai buyers. If you believe your import qualifies under an exception, our team can help with documentation. We ship to Laem Chabang Port.',
            'models' => 'Commercial vehicles, trucks, and specialty equipment only due to import restrictions',
        ],
    ],
    'Oceania' => [
        [
            'country' => 'Australia',
            'intro' => 'Australia allows certain categories of used vehicles to be imported from Japan. The SEVS (Specialist and Enthusiast Vehicle Scheme) governs which models are eligible.',
            'rules' => [
                'Only vehicles listed on the SEVS register can be imported as used vehicles (enthusiast, specialist, or campervan categories)',
                'Vehicles must be imported through a registered RAWS (Registered Automotive Workshop Scheme) workshop for compliance',
                'Import duty: 5% of customs value, plus 10% GST',
                'Vehicles must meet ADR (Australian Design Rules) safety and emission standards',
                'Right hand drive vehicles are compatible',
                'Asbestos free certification may be required for older vehicles',
            ],
            'provides' => 'We ship to Australian ports (Sydney, Melbourne, Brisbane, Fremantle). We provide all Japanese export documents and can verify SEVS eligibility for specific models before you buy. We recommend partnering with a RAWS workshop in your state for compliance fitting.',
            'models' => 'Nissan Skyline GT-R, Toyota Supra, Mazda RX-7, Nissan Silvia, Toyota Land Cruiser 70 Series, Suzuki Jimny',
        ],
        [
            'country' => 'New Zealand',
            'intro' => 'New Zealand is one of the easiest countries to import a Japanese used car into. The country has well established processes and right hand drive roads, making it a natural market for Japanese vehicles.',
            'rules' => [
                'No age restrictions on used vehicle imports',
                'All vehicles must meet NZ emission and safety standards (Entry Certification)',
                'Border inspection by MPI (Ministry for Primary Industries) for biosecurity',
                'Import duty: varies by vehicle type, often 0% for passenger vehicles from Japan under trade agreements',
                'GST: 15% on the imported value',
                'Vehicles must pass a WoF (Warrant of Fitness) or CoF (Certificate of Fitness) before registration',
            ],
            'provides' => 'Full export documentation, shipping to Auckland, Wellington, Christchurch, or Lyttelton. We coordinate pre shipment inspections as required and provide all documents for NZ Customs and Entry Certification.',
            'models' => 'Toyota Aqua, Mazda Demio, Suzuki Swift, Toyota Hilux, Nissan Leaf, Honda Fit, Subaru Legacy',
        ],
    ],
];
@endphp

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        @foreach($regions as $regionName => $countries)
            <div>
                <div class="flex items-center gap-3 mb-8">
                    <span class="w-1.5 h-8 rounded-full bg-gradient-to-b from-blue-500 to-indigo-600"></span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $regionName }}</h2>
                </div>

                <div class="space-y-8">
                    @foreach($countries as $guide)
                        <div class="bg-gray-50 rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8">
                            <h3 class="text-xl lg:text-2xl font-bold text-gray-900 mb-4">
                                Importing Japanese Cars to {{ $guide['country'] }}
                            </h3>
                            <p class="text-gray-600 leading-relaxed mb-6">{{ $guide['intro'] }}</p>

                            <div class="mb-6">
                                <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                    Key Import Rules
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($guide['rules'] as $rule)
                                        <li class="flex items-start gap-3 text-gray-700">
                                            <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span>{{ $rule }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                                    <h4 class="font-bold text-gray-900 mb-2">What Marina Traders Provides</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">{{ $guide['provides'] }}</p>
                                </div>
                                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                                    <h4 class="font-bold text-gray-900 mb-2">Popular Models for {{ $guide['country'] }}</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">{{ $guide['models'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-16 lg:py-20 bg-gradient-to-br from-blue-600 to-indigo-700 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white -mr-32 -mt-32 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-white -ml-32 -mb-32 blur-3xl"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
            Not Sure About Your Country's Rules?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Our team has shipped to over 50 countries and can answer your import questions. Tell us where you are and what car you are looking at, and we will walk you through the process.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Contact Us
            </a>
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all duration-300">
                Browse Cars
            </a>
        </div>
    </div>
</section>
@endsection
