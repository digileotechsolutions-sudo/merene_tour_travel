<form class="content-form" method="post" action="{{ route('admin.content.store') }}" enctype="multipart/form-data">
  @csrf
  <input type="hidden" name="kind" value="{{ $kind }}">
  <input type="hidden" name="id" value="{{ $item?->id }}">
  <label>Title <input name="title" maxlength="160" required value="{{ old('title', $item?->title) }}"></label>
  @if ($kind === 'blog')
    <label>Post <textarea name="body" maxlength="12000" required>{{ old('body', $item?->body) }}</textarea></label>
  @elseif ($kind === 'poster')
    <label>Image (JPG or PNG) <input type="file" name="image" accept="image/jpeg,image/png" @if ($needsImage) required @endif></label>
    <label>Caption <textarea name="body" maxlength="12000">{{ old('body', $item?->body) }}</textarea></label>
  @elseif ($kind === 'gallery')
    <label>Replace image (optional) <input type="file" name="image" accept="image/jpeg,image/png"></label>
  @elseif ($needsImage)
    <label>Image (JPG or PNG) <input type="file" name="image" accept="image/jpeg,image/png" required></label>
  @endif
  <button name="action" value="save">Save and publish</button>
  @if ($item)
    <button name="action" value="remove" formnovalidate onclick="return confirm('Remove this item from the website?')">Remove</button>
  @endif
</form>
