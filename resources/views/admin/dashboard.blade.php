<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Merene Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font: 1rem/1.5 "Poppins", Arial, sans-serif; margin: 2rem auto; padding: 0 1rem; max-width: 1100px; color: #102c46; background: #faf6ee; }
    section { background: white; padding: 1.2rem; border-radius: 1rem; margin: 1rem 0; }
    form.content-form { padding: 1rem 0; border-bottom: 1px solid #ddd; }
    label { display: block; margin: .5rem 0; }
    input, textarea, button { font: inherit; padding: .4rem; max-width: 100%; }
    textarea { display: block; width: min(100%, 40rem); min-height: 5rem; }
    img { max-width: 12rem; max-height: 9rem; object-fit: contain; }
    .table { overflow-x: auto; } table { border-collapse: collapse; background: white; width: 100%; }
    th, td { text-align: left; vertical-align: top; padding: .7rem; border-bottom: 1px solid #ddd; white-space: pre-wrap; }
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
    .errors { color: #8e2c20; }
    .status { color: #1d5a35; }
  </style>
</head>
<body>
  <div class="toolbar">
    <p><a href="{{ route('home') }}">View website</a></p>
    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
  </div>
  <h1>Merene Admin</h1>
  @if (session('status')) <p class="status" role="status">{{ session('status') }}</p> @endif
  @if ($errors->any()) <ul class="errors" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif

  <section>
    <h2>Gallery photos</h2>
    <p>Add a photo below, or edit the title and optionally replace an uploaded photo.</p>
    @include('admin.content-form', ['kind' => 'gallery', 'item' => null, 'needsImage' => true])
    @foreach ($content->get('gallery', collect()) as $item)
      <img src="{{ route('media.show', $item->id) }}" alt="{{ $item->title }}" loading="lazy">
      @include('admin.content-form', ['kind' => 'gallery', 'item' => $item, 'needsImage' => false])
    @endforeach
  </section>

  <section>
    <h2>Blog posts</h2>
    <p>Use each post form to edit its title or text, then save or remove it.</p>
    @include('admin.content-form', ['kind' => 'blog', 'item' => null, 'needsImage' => false])
    @foreach ($content->get('blog', collect()) as $item)
      @include('admin.content-form', ['kind' => 'blog', 'item' => $item, 'needsImage' => false])
    @endforeach
  </section>

  <section>
    <h2>Website poster</h2>
    @php($poster = $content->get('poster', collect())->first())
    @if ($poster)
      @if ($poster->mime || $poster->storage_path)
        <img src="{{ route('media.show', $poster->id) }}" alt="{{ $poster->title }}" loading="lazy">
      @endif
      @include('admin.content-form', ['kind' => 'poster', 'item' => $poster, 'needsImage' => false])
    @else
      @include('admin.content-form', ['kind' => 'poster', 'item' => null, 'needsImage' => true])
    @endif
  </section>

  <section>
    <h2>Consultation requests</h2>
    <p>Showing up to 200 recent requests. Dates are in UTC.</p>
    <div class="table">
      <table>
        <thead><tr><th>Received</th><th>Name</th><th>Email</th><th>Country</th><th>Help needed</th></tr></thead>
        <tbody>
          @forelse ($requests as $request)
            <tr>
              <td>{{ $request->created_at }}</td><td>{{ $request->name }}</td><td>{{ $request->email }}</td>
              <td>{{ $request->country_of_interest }}</td><td>{{ $request->help_needed }}</td>
            </tr>
          @empty
            <tr><td colspan="5">No consultation requests yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</body>
</html>
