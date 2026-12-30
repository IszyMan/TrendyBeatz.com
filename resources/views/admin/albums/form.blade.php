@php
    $editing = $album !== null;

    $selectedArtist = (string) old(
        'artist_id',
        $album->artist_id ?? ''
    );
@endphp

<form
    class="admin-panel admin-form-grid"
    method="POST"
    enctype="multipart/form-data"
    action="{{ $editing
        ? route('admin.albums.update', $album->id)
        : route('admin.albums.store') }}"
>
    @csrf

    @if ($editing)
        @method('PUT')

        <p class="admin-field-wide">
            <strong>Album ID:</strong> {{ $album->id }}
        </p>
    @endif

    @if (!$editing)
        <label class="admin-field">
            Album ID (optional)

            <input
                type="number"
                name="album_id"
                min="1"
                step="1"
                value="{{ old('album_id') }}"
                placeholder="Leave blank for automatic ID"
            >

            <small>
                Enter an unused ID, or leave blank to assign one automatically.
            </small>

            @error('album_id')
                <small style="color: #b91c1c;">{{ $message }}</small>
            @enderror
        </label>
    @endif

   <!-- <label class="admin-field admin-field-wide">
        Search artists

        <input
            type="search"
            id="album-artist-search"
            placeholder="Search by artist name..."
            autocomplete="off"
        >
    </label>-->

    <label class="admin-field admin-field-wide">
        Artist

        <select name="artist_id" id="album-artist" required>
            <option value="">Choose an existing artist</option>

            @foreach ($artists as $artist)
                <option
                    value="{{ $artist->id }}"
                    @selected($selectedArtist === (string) $artist->id)
                >
                    {{ $artist->stage_name ?: $artist->full_name }}
                </option>
            @endforeach
        </select>

        @if ($artists->isEmpty())
            <small>
                Create an artist profile before adding an album.
            </small>
        @endif
    </label>

    <label class="admin-field admin-field-wide">
        Album title

        <input
            type="text"
            name="title"
            maxlength="191"
            value="{{ old('title', $album->title ?? '') }}"
            required
        >
    </label>

    <label class="admin-field">
        Featuring

        <input
            type="text"
            name="featuring"
            maxlength="191"
            value="{{ old('featuring', $album->featuring ?? '') }}"
        >
    </label>

    <label class="admin-field">
        Release year

        <input
            type="number"
            name="released_year"
            min="1900"
            max="2099"
            step="1"
            value="{{ old('released_year', $album->released_year ?? '') }}"
            required
        >
    </label>

    <label class="admin-field">
        Release date

        <input
            type="date"
            name="released_date"
            value="{{ old('released_date', $album->released_date ?? '') }}"
        >
    </label>

    <label class="admin-field admin-field-wide">
        Description

        <textarea
            name="description"
            rows="8"
        >{{ old('description', $album->description ?? '') }}</textarea>
    </label>
    
    <label class="admin-field admin-field-wide">
        Digital Store URL
    
        <input
            type="url"
            name="buy_song"
            maxlength="2048"
            value="{{ old('buy_song', $album->buy_song ?? '') }}"
            placeholder="https://..."
        >
    
        @error('buy_song')
            <small style="color: #b91c1c;">{{ $message }}</small>
        @enderror
    </label>

    <label class="admin-field admin-field-wide">
        Album cover

        <input
            type="file"
            name="cover_image"
            accept="image/jpeg,image/png,image/webp,image/gif"
        >

        @if ($editing && filled($album->cover_url))
            <small>
                Current image: {{ $album->cover_url }}
            </small>
        @endif
    </label>
    <br>

    <label class="admin-field admin-field-wide">
       <span style="color:red"> COPYRIGHT PERMISSION IMAGE</span>

        <input
            type="file"
            id="album-copyright-image"
            name="copyright_image"
            accept="image/jpeg,image/png,image/webp"
        >

        <small>
            Optional. JPG, PNG or WebP.
            Without a permission image, the Fair Use notice is displayed.
        </small>

        @error('copyright_image')
            <span style="color: #b91c1c;">{{ $message }}</span>
        @enderror
    </label>

    @if ($editing && filled($album->copyright_image ?? null))
        <div class="admin-field admin-field-wide">
            <div
                id="album-copyright-preview"
                style="position: relative; width: 90px;"
            >
                <img
                    src="{{ asset('images/copyright/' . basename($album->copyright_image)) }}"
                    alt="Current copyright permission"
                    style="display: block; width: 90px; height: 90px; object-fit: contain; border: 1px solid #ddd; border-radius: 4px;"
                >
    
                <button
                    type="button"
                    id="remove-album-copyright-button"
                    title="Remove copyright image"
                    aria-label="Remove copyright image"
                    style="position: absolute; top: -7px; right: -7px; width: 22px; height: 22px; background: #dc2626; color: #fff; border: none; border-radius: 50%; font-size: 18px; line-height: 20px; padding: 0; cursor: pointer;"
                >
                    &times;
                </button>
            </div>
    
            <small
                id="album-copyright-remove-message"
                style="color: #b91c1c;"
                hidden
            >
                Copyright permission image will be removed when you save changes.
            </small>
        </div>
    @endif
    
    <input
        type="hidden"
        name="remove_copyright_image"
        id="remove-album-copyright-image"
        value="{{ old('remove_copyright_image', 0) }}"
    >

    <input type="hidden" name="IsPublished" value="NO">

    <div class="admin-checks admin-field-wide">
        <label>
            <input
                type="checkbox"
                name="IsPublished"
                value="YES"
                @checked(
                    old('IsPublished', $album->IsPublished ?? 'NO') === 'YES'
                )
            >

            Published
        </label>
    </div>

    <div class="admin-field-wide">
        <button
            class="admin-button"
            type="submit"
            @disabled($artists->isEmpty())
        >
            {{ $editing ? 'Save Changes' : 'Create Album' }}
        </button>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const search = document.getElementById('album-artist-search');
        const select = document.getElementById('album-artist');

        if (!search || !select) {
            return;
        }

        const allOptions = Array.from(select.options).map(option => ({
            value: option.value,
            text: option.textContent.trim()
        }));

        search.addEventListener('input', () => {
            const query = search.value.trim().toLowerCase();
            const selectedValue = select.value;

            select.replaceChildren();

            for (const item of allOptions) {
                if (
                    item.value === ''
                    || item.value === selectedValue
                    || item.text.toLowerCase().includes(query)
                ) {
                    select.add(new Option(
                        item.text,
                        item.value,
                        false,
                        item.value === selectedValue
                    ));
                }
            }

            select.value = selectedValue;
        });
    });
</script>

<script>
    (() => {
        const removeButton = document.getElementById(
            'remove-album-copyright-button'
        );

        const removeInput = document.getElementById(
            'remove-album-copyright-image'
        );

        const preview = document.getElementById(
            'album-copyright-preview'
        );

        const message = document.getElementById(
            'album-copyright-remove-message'
        );

        const fileInput = document.getElementById(
            'album-copyright-image'
        );

        if (!removeButton || !removeInput || !preview || !message || !fileInput) {
            return;
        }

        removeButton.addEventListener('click', () => {
            removeInput.value = '1';
            preview.hidden = true;
            message.hidden = false;
            fileInput.value = '';
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                removeInput.value = '0';
                message.hidden = true;
                preview.hidden = true;
            } else {
                const removing = removeInput.value === '1';

                preview.hidden = removing;
                message.hidden = !removing;
            }
        });

        if (removeInput.value === '1') {
            preview.hidden = true;
            message.hidden = false;
        }
    })();
</script>