<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SitePageController extends Controller
{
    private const SERVICES = [
        [
            'slug' => 'flight-booking',
            'title' => 'International Flight Booking',
            'description' => 'Explore flight options and plan the journey that works for you.',
            'assistance' => 'International flight booking',
        ],
        [
            'slug' => 'visa-assistance',
            'title' => 'Visa Assistance',
            'description' => 'Get guidance on visa application steps and documentation requirements.',
            'assistance' => 'Visa assistance',
        ],
        [
            'slug' => 'hotel-reservations',
            'title' => 'Hotel Reservations',
            'description' => 'Find accommodation options to suit your destination and travel plans.',
            'assistance' => 'Hotel reservations',
        ],
        [
            'slug' => 'travel-consultation',
            'title' => 'Travel Consultation',
            'description' => 'Talk through your plans with our team and get personalised guidance.',
            'assistance' => 'Travel consultation',
        ],
    ];

    private const DESTINATION_OPTIONS = [
        'United Arab Emirates',
        'United Kingdom',
        'Canada',
        'United States',
        'France',
        'Australia',
        'Germany',
        'Italy',
        'Poland',
        'Romania',
        'Saudi Arabia',
        'Turkey',
        'Qatar',
        'Other country',
        'Undecided',
    ];

    private const COUNTRY_FLAGS = [
        'Kenya' => 'ke',
        'United Arab Emirates' => 'ae',
        'United Kingdom' => 'gb',
        'Canada' => 'ca',
        'United States' => 'us',
        'France' => 'fr',
        'Australia' => 'au',
        'Germany' => 'de',
        'Italy' => 'it',
        'Poland' => 'pl',
        'Romania' => 'ro',
        'Saudi Arabia' => 'sa',
        'Turkey' => 'tr',
        'Qatar' => 'qa',
    ];

    private const FEATURED_DESTINATIONS = [
        ['slug' => 'dubai', 'name' => 'Dubai', 'country' => 'United Arab Emirates', 'description' => 'Discover city life, culture and desert horizons.', 'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'united-kingdom', 'name' => 'United Kingdom', 'country' => 'United Kingdom', 'description' => 'Explore historic landmarks and lively cities.', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'canada', 'name' => 'Canada', 'country' => 'Canada', 'description' => 'Make room for vibrant cities and open spaces.', 'image' => 'https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'united-states', 'name' => 'United States', 'country' => 'United States', 'description' => 'Find your next experience across a vast country.', 'image' => 'https://images.unsplash.com/photo-1485738422979-f5c462d49f74?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'france', 'name' => 'France', 'country' => 'France', 'description' => 'Take in celebrated sights, art and cuisine.', 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'australia', 'name' => 'Australia', 'country' => 'Australia', 'description' => 'Discover coastal cities and far-reaching landscapes.', 'image' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'rome', 'name' => 'Rome', 'country' => 'Italy', 'description' => 'Explore ancient landmarks, lively piazzas and Italian cuisine.', 'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'turkey', 'name' => 'Turkey', 'country' => 'Turkey', 'description' => 'Discover Istanbul, historic sites and the coastlines of Turkey.', 'image' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=850&q=78'],
        ['slug' => 'saudi-arabia', 'name' => 'Saudi Arabia', 'country' => 'Saudi Arabia', 'description' => 'Explore Saudi Arabia’s heritage, modern cities and cultural landmarks.', 'image' => 'https://images.unsplash.com/photo-1586724237569-f3d0c1dee8c6?auto=format&fit=crop&w=850&q=78'],
    ];

    public function about(): View
    {
        return $this->render('about');
    }

    public function services(): View
    {
        return $this->render('services', ['services' => self::SERVICES]);
    }

    public function service(string $service): View
    {
        $item = collect(self::SERVICES)->firstWhere('slug', $service);
        abort_if($item === null || $service === 'visa-assistance', 404);

        return $this->render('service-detail', compact('item'));
    }

    public function destinations(): View
    {
        return $this->render('destinations', [
            'destinations' => self::FEATURED_DESTINATIONS,
            'countryFlags' => self::COUNTRY_FLAGS,
        ]);
    }

    public function destination(string $destination): View
    {
        $item = collect(self::FEATURED_DESTINATIONS)->firstWhere('slug', $destination);
        abort_if($item === null, 404);

        return $this->render('destination-detail', [
            'item' => $item,
            'countryFlags' => self::COUNTRY_FLAGS,
        ]);
    }

    public function gallery(): View
    {
        $galleryAssets = collect(File::files(public_path('IMG')))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
            ->sortBy(fn ($file) => strtolower($file->getFilename()))
            ->values()
            ->map(fn ($file, $index) => [
                'src' => asset('IMG/'.rawurlencode($file->getFilename())),
                'alt' => 'Merene travel gallery photo '.($index + 1),
            ]);
        $gallery = SiteContent::query()
            ->where('kind', 'gallery')
            ->orderByDesc('id')
            ->get(['id', 'title']);

        return $this->render('gallery', compact('galleryAssets', 'gallery'));
    }

    public function visaAssistance(): View
    {
        return $this->render('visa');
    }

    public function contact(Request $request): View
    {
        $selectedDestination = $request->query('destination');
        if (! in_array($selectedDestination, self::DESTINATION_OPTIONS, true)) {
            $selectedDestination = '';
        }

        $assistanceOptions = array_column(self::SERVICES, 'assistance');
        $assistanceOptions[] = 'Multiple services';
        $assistanceOptions[] = 'Other travel enquiry';
        $selectedAssistance = $request->query('assistance');
        if (! in_array($selectedAssistance, $assistanceOptions, true)) {
            $selectedAssistance = '';
        }

        return $this->render('contact', [
            'destinationOptions' => self::DESTINATION_OPTIONS,
            'countryFlags' => self::COUNTRY_FLAGS,
            'selectedDestination' => $selectedDestination,
            'assistanceOptions' => $assistanceOptions,
            'selectedAssistance' => $selectedAssistance,
        ]);
    }

    private function render(string $page, array $data = []): View
    {
        return view('site-page', array_merge(['page' => $page], $data));
    }
}
