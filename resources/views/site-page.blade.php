@extends('layouts.site')

@section('title')
  @switch($page)
    @case('about') About Us @break
    @case('services') Our Services @break
    @case('destinations') Destinations @break
    @case('destination-detail') {{ $item['name'] }} travel @break
    @case('service-detail') {{ $item['title'] }} @break
    @case('gallery') Travel Gallery @break
    @case('visa') Visa Assistance @break
    @case('contact') Contact Us @break
  @endswitch
@endsection

@section('description')
  @switch($page)
    @case('about') Learn about Merene Tour and Travel and our Nairobi team. @break
    @case('services') Explore travel planning services from Merene Tour and Travel. @break
    @case('destinations') Browse featured international destinations and plan your trip. @break
    @case('destination-detail') Explore travel information for {{ $item['name'] }}. @break
    @case('service-detail') Learn about {{ strtolower($item['title']) }} from Merene Tour and Travel. @break
    @case('gallery') View travel moments from Merene Tour and Travel. @break
    @case('visa') Get guidance on visa application steps and documentation. @break
    @case('contact') Contact the Merene Tour and Travel team in Nairobi. @break
  @endswitch
@endsection

@section('content')
  @if ($page === 'about')
    <section class="page-hero">
      <div class="container">
        <p class="eyebrow">A team by your side</p>
        <h1>Your Trusted Travel Partner in Nairobi</h1>
        <p class="page-intro">Merene Tour and Travel is a customer-focused travel agency in Nairobi, helping travellers plan international journeys with clear, personal guidance.</p>
      </div>
    </section>
    <section class="page-content">
      <div class="container">
        <div class="about-grid">
          <img class="about-photo" src="{{ asset('about-us.jpeg') }}" alt="Merene team assisting a traveler at the airport in Nairobi" width="768" height="1024">
          <div>
            <p>Whether you're exploring flight options, preparing visa documents or looking for a place to stay, our team is here to help you understand your next steps.</p>
            <div class="mission-grid">
              <div class="mission-card"><strong>Our mission</strong><span>Make planning international travel feel more supported and straightforward.</span></div>
              <div class="mission-card"><strong>Our vision</strong><span>Help more travellers approach their journeys with confidence.</span></div>
            </div>
            <a class="action-link" href="{{ route('contact') }}">Talk to our team</a>
          </div>
        </div>
        <div class="feature-grid">
          <article class="content-card feature-card"><h3>Personalised Assistance</h3><p>Discuss your plans with a team ready to listen and help you explore options.</p></article>
          <article class="content-card feature-card"><h3>Professional Travel Guidance</h3><p>Get clear information to help you make informed travel-planning decisions.</p></article>
          <article class="content-card feature-card"><h3>Transparent Communication</h3><p>Ask questions and understand the steps involved in planning your journey.</p></article>
          <article class="content-card feature-card"><h3>Dedicated Customer Support</h3><p>Reach out to our Nairobi team when you need a hand with your plans.</p></article>
        </div>
      </div>
    </section>
  @elseif ($page === 'services')
    <section class="page-hero"><div class="container"><p class="eyebrow">Thoughtful travel support</p><h1>Travel Solutions Designed Around You</h1><p class="page-intro">From planning your journey to preparing for departure, we're here to make international travel easier.</p></div></section>
    <section class="page-content"><div class="container page-grid">
      @foreach ($services as $service)
        <article class="content-card">
          <h2>{{ $service['title'] }}</h2>
          <p>{{ $service['description'] }}</p>
          <a class="action-link" href="{{ $service['slug'] === 'visa-assistance' ? route('visa-assistance') : route('services.show', ['service' => $service['slug']]) }}">Learn more</a>
        </article>
      @endforeach
      <article class="content-card"><h2>Overseas Work Enquiries</h2><p>Looking into overseas work? Ask our team about current job enquiries and application requirements.</p><a class="action-link" href="https://wa.me/254798804305?text=Hello%20Merene%2C%20I%27d%20like%20to%20ask%20about%20overseas%20job%20enquiries." target="_blank" rel="noopener noreferrer">Ask on WhatsApp ↗</a></article>
    </div></section>
  @elseif ($page === 'service-detail')
    <section class="page-hero"><div class="container"><p class="eyebrow">Travel service</p><h1>{{ $item['title'] }}</h1><p class="page-intro">{{ $item['description'] }}</p></div></section>
    <section class="page-content"><div class="container page-grid">
      <article class="content-card"><h2>Plan with personal guidance</h2><p>{{ $item['description'] }}</p><p>Share your travel plans with our Nairobi team to discuss the support that fits your journey.</p><a class="action-link" href="{{ route('contact', ['assistance' => $item['assistance']]) }}">Ask about this service</a></article>
    </div></section>
  @elseif ($page === 'destinations')
    <section class="page-hero"><div class="container"><p class="eyebrow">A world of possibilities</p><h1>Where Would You Like to Go?</h1><p class="page-intro">Discover exciting international destinations and start planning your next adventure.</p></div></section>
    <section class="page-content"><div class="container destination-grid">
      @foreach ($destinations as $destination)
        <article class="destination-card">
          <img src="{{ $destination['image'] }}" alt="{{ $destination['name'] }} travel destination" width="850" height="1100" loading="lazy">
          <div class="destination-copy"><h2><img class="country-flag" src="{{ asset('flags/'.$countryFlags[$destination['country']].'.png') }}" alt="" aria-hidden="true"> {{ $destination['name'] }}</h2><p>{{ $destination['description'] }}</p><a class="action-link" href="{{ route('destinations.show', ['destination' => $destination['slug']]) }}">Explore destination</a></div>
        </article>
      @endforeach
    </div></section>
  @elseif ($page === 'destination-detail')
    <section class="page-hero"><div class="container"><p class="eyebrow"><img class="country-flag" src="{{ asset('flags/'.$countryFlags[$item['country']].'.png') }}" alt="" aria-hidden="true"> {{ $item['country'] }}</p><h1>Travel to {{ $item['name'] }}</h1><p class="page-intro">{{ $item['description'] }}</p></div></section>
    <section class="page-content"><div class="container page-grid">
      <article class="content-card"><img src="{{ $item['image'] }}" alt="{{ $item['name'] }} travel destination" width="850" height="1100"><h2>Start planning your trip</h2><p>{{ $item['description'] }} Talk with our Nairobi team about your travel plans and the support you need.</p><a class="action-link" href="{{ route('contact', ['destination' => $item['country']]) }}">Plan a trip to {{ $item['name'] }}</a></article>
    </div></section>
  @elseif ($page === 'gallery')
    <section class="page-hero"><div class="container"><p class="eyebrow">Travel moments</p><h1>A Little Inspiration for the Road</h1><p class="page-intro">Photos from Merene journeys and travel experiences.</p></div></section>
    <section class="page-content"><div class="container">
      @if ($galleryAssets->isNotEmpty() || $gallery->isNotEmpty())
        <div class="gallery-grid">
          @foreach ($galleryAssets as $photo)<img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy">@endforeach
          @foreach ($gallery as $photo)<img src="{{ route('media.show', $photo->id) }}" alt="{{ $photo->title }}" loading="lazy">@endforeach
        </div>
      @else
        <p class="empty-state">Travel photos will appear here soon.</p>
      @endif
    </div></section>
  @elseif ($page === 'visa')
    <section class="page-hero"><div class="container"><p class="eyebrow">Visa assistance</p><h1>Guidance for Your Visa Preparation</h1><p class="page-intro">Get guidance on visa application steps and documentation requirements for your travel plans.</p></div></section>
    <section class="page-content"><div class="container page-grid">
      <article class="content-card"><h2>Understand the steps</h2><p>Talk through the application steps and questions relevant to your destination.</p></article>
      <article class="content-card"><h2>Prepare your documents</h2><p>Get guidance on documentation requirements as you prepare for your journey.</p></article>
      <article class="content-card"><h2>Plan with support</h2><p>Our Nairobi team can help you discuss your travel plans and the support you need.</p><a class="action-link" href="{{ route('contact', ['assistance' => 'Visa assistance']) }}">Ask about visa assistance</a></article>
    </div></section>
  @elseif ($page === 'contact')
    @php($selectedCountry = old('country', $selectedDestination))
    <section class="page-hero"><div class="container"><p class="eyebrow"><img class="country-flag" src="{{ asset('flags/'.$countryFlags['Kenya'].'.png') }}" alt="" aria-hidden="true"> We're here in Nairobi, Kenya</p><h1>Let's Talk About Your Plans</h1><p class="page-intro">Get in touch with our team or visit us in the heart of Nairobi.</p></div></section>
    <section class="page-content"><div class="container contact-grid">
      <div>
        <div class="contact-details">
          <div class="contact-item"><strong><img class="country-flag" src="{{ asset('flags/'.$countryFlags['Kenya'].'.png') }}" alt="" aria-hidden="true"> Visit our Nairobi office</strong><span>Laxmi Plaza, Biashara Street, 3rd Floor, Office 4</span></div>
          <div class="contact-item"><strong>Office hours</strong><span>Monday–Saturday, 8:00 a.m.–7:00 p.m.</span></div>
          <div class="contact-item"><strong>Call us</strong><a href="tel:+254798804305">0798 804 305</a></div>
          <div class="contact-item"><strong>Email us</strong><a href="mailto:merenetravels@gmail.com">merenetravels@gmail.com</a></div>
          <div class="contact-item"><strong>WhatsApp</strong><a href="https://wa.me/254798804305" target="_blank" rel="noopener noreferrer">Message our team</a></div>
        </div>
        <iframe class="map-frame" title="Map showing Merene Tour and Travel at Laxmi Plaza, Biashara Street, Nairobi" src="https://maps.google.com/maps?q=Laxmi%20Plaza%2C%20Biashara%20Street%2C%20Nairobi%2C%20Kenya&amp;z=16&amp;output=embed" width="700" height="350" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <a class="map-link" href="https://www.google.com/maps/dir/?api=1&amp;destination=Laxmi%20Plaza%2C%20Biashara%20Street%2C%20Nairobi%2C%20Kenya" target="_blank" rel="noopener noreferrer">Get directions to our office ↗</a>
      </div>
      <form class="contact-form" action="{{ route('consultations.store') }}" method="post">
        @csrf
        <div class="field field-full"><label for="contact-name">Full name</label><input id="contact-name" name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field field-full"><label for="contact-email">Email address</label><input id="contact-email" type="email" name="email" autocomplete="email" maxlength="254" value="{{ old('email') }}" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field field-full"><label for="contact-country">Destination</label><select id="contact-country" name="country" required><option value="" data-flag="">Choose a destination</option>@foreach ($destinationOptions as $destination)<option value="{{ $destination }}" data-flag="{{ $countryFlags[$destination] ?? '' }}" @selected($selectedCountry === $destination)>{{ $destination }}</option>@endforeach</select><div class="selected-country-flag" id="contact-country-flag" data-flag-base="{{ asset('flags') }}/" @if (! isset($countryFlags[$selectedCountry])) hidden @endif><img class="country-flag" id="contact-country-flag-image" alt="" aria-hidden="true" @if (isset($countryFlags[$selectedCountry])) src="{{ asset('flags/'.$countryFlags[$selectedCountry].'.png') }}" @endif><span id="contact-country-flag-name">@if (isset($countryFlags[$selectedCountry])){{ $selectedCountry }}@endif</span></div>@error('country')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field field-full" id="contact-other-country-field" @if (old('country', $selectedDestination) !== 'Other country') hidden @endif><label for="contact-other-country">Which country?</label><input id="contact-other-country" name="otherCountry" maxlength="100" value="{{ old('otherCountry') }}" @disabled(old('country', $selectedDestination) !== 'Other country') @required(old('country', $selectedDestination) === 'Other country')>@error('otherCountry')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field field-full"><label for="contact-help">Phone number and travel details</label><textarea id="contact-help" name="help" maxlength="600" required>{{ old('help', $selectedAssistance ? 'Assistance requested: '.$selectedAssistance.PHP_EOL : '') }}</textarea><span class="form-note">Include a phone number and the type of assistance you need.</span>@error('help')<span class="field-error">{{ $message }}</span>@enderror</div>
        <button class="submit-button" type="submit">Send Travel Enquiry</button>
      </form>
    </div></section>
    <script>
      const countrySelect = document.querySelector("#contact-country");
      const otherCountryField = document.querySelector("#contact-other-country-field");
      const otherCountryInput = document.querySelector("#contact-other-country");
      const countryFlag = document.querySelector("#contact-country-flag");
      const countryFlagImage = document.querySelector("#contact-country-flag-image");
      const countryFlagName = document.querySelector("#contact-country-flag-name");
      function updateCountryFlag() {
        const selectedOption = countrySelect.options[countrySelect.selectedIndex];
        const flagCode = selectedOption.dataset.flag;
        if (!flagCode) {
          countryFlag.hidden = true;
          return;
        }

        countryFlagImage.src = countryFlag.dataset.flagBase + flagCode + ".png";
        countryFlagName.textContent = selectedOption.value;
        countryFlag.hidden = false;
      }

      countrySelect.addEventListener("change", () => {
        const needsCountry = countrySelect.value === "Other country";
        otherCountryField.hidden = !needsCountry;
        otherCountryInput.disabled = !needsCountry;
        otherCountryInput.required = needsCountry;
        updateCountryFlag();
      });
      updateCountryFlag();
    </script>
  @endif
@endsection
