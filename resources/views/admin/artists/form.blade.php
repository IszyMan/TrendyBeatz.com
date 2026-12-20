@php
    $editing = $artist !== null;
@endphp

<form
    class="admin-panel admin-form-grid"
    method="POST"
    enctype="multipart/form-data"
    action="{{ $editing
        ? route('admin.artists.update', $artist->id)
        : route('admin.artists.store') }}"
>
    @csrf

    @if ($editing)
        @method('PUT')

        <p class="admin-field-wide">
            <strong>Artist ID:</strong>
            {{ $artist->artist_id }}
        </p>
    @endif

    @foreach ([
        'Stage_Name' => 'Stage name',
        'Fullname' => 'Full name',
        'RecordLabel' => 'Record label',
        'Genres' => 'Genres',
    ] as $field => $label)
        <label class="admin-field">
            {{ $label }}

            <input
                type="text"
                name="{{ $field }}"
                maxlength="191"
                value="{{ old($field, $artist->{$field} ?? '') }}"
                @required($field === 'Stage_Name')
            >
        </label>
    @endforeach

    <label class="admin-field">
        Country

        <select name="country_id" required>
            @foreach ([
                'naija' => 'Naija',
                'ghana' => 'Ghana',
                'african' => 'African',
            ] as $value => $label)
                <option
                    value="{{ $value }}"
                    @selected(
                        old('country_id', $artist->country_key ?? 'naija')
                            === $value
                    )
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </label>

    <!--<label class="admin-field">
        Artist category ID

        <input
            type="number"
            name="category_id"
            min="0"
            max="2147483647"
            required
            value="{{ old('category_id', $artist->category_id ?? '') }}"
        >
    </label>

    <label class="admin-field">
        Display order

        <input
            type="number"
            name="order_id"
            min="0"
            max="2147483647"
            required
            value="{{ old('order_id', $artist->order_id ?? '') }}"
        >
    </label>-->

    <label class="admin-field">
        Net worth ID

        <input
            type="number"
            name="networth_id"
            min="0"
            max="2147483647"
            value="{{ old('networth_id', $artist->networth_id ?? '') }}"
        >
    </label>

    <label class="admin-field">
        Also comedian?

        <select name="Is_also_comedian" required>
            <option
                value="0"
                @selected(
                    (string) old(
                        'Is_also_comedian',
                        $artist->Is_also_comedian ?? 0
                    ) === '0'
                )
            >
                No
            </option>

            <option
                value="1"
                @selected(
                    (string) old(
                        'Is_also_comedian',
                        $artist->Is_also_comedian ?? 0
                    ) === '1'
                )
            >
                Yes
            </option>
        </select>
    </label>

    <label class="admin-field admin-field-wide">
        Artist biography

        <textarea
            name="Place_Birth"
            rows="10"
            placeholder="Write the artist biography..."
        >{{ old('Place_Birth', $artist->Place_Birth ?? '') }}</textarea>
    </label>
    <br>

    <label class="admin-field admin-field-wide">
        PROFILE IMAGE

        <input
            type="file"
            name="profile_image"
            accept="image/jpeg,image/png,image/webp,image/gif"
        >

        @if ($editing && filled($artist->img))
            <small>Current image: {{ $artist->img }}</small>
        @endif
    </label>
    
    <br>
    
    <label class="admin-field admin-field-wide">
        <span style="color: red;">
            GENERAL COPYRIGHT PERMISSION IMAGE
        </span>
    
        <input
            type="file"
            id="artist-copyright-image"
            name="copyright_image"
            accept="image/jpeg,image/png,image/webp"
        >
    
        <small>
            Optional. JPG or PNG.
            This permission applies to the artist's music,
            albums and videos unless a more specific
            copyright permission exists.
        </small>
    
        @error('copyright_image')
            <span style="color: #b91c1c;">
                {{ $message }}
            </span>
        @enderror
    </label>
    
    @if ($editing && filled($artist->copyright_image ?? null))
        <div class="admin-field admin-field-wide">
            <div
                id="artist-copyright-preview"
                style="position: relative; width: 90px;"
            >
                <img
                    src="{{ asset('images/copyright/' . basename($artist->copyright_image)) }}"
                    alt="Copyright permission"
                    style="display: block; width: 90px; height: 90px; object-fit: contain; border: 1px solid #ddd; border-radius: 4px;"
                >
    
                <button
                    type="button"
                    id="remove-artist-copyright-button"
                    title="Remove copyright image"
                    aria-label="Remove copyright image"
                    style="position: absolute; top: -7px; right: -7px; width: 22px; height: 22px; background: #dc2626; color: #fff; border: none; border-radius: 50%; font-size: 18px; line-height: 20px; padding: 0; cursor: pointer;"
                >
                    &times;
                </button>
            </div>
    
            <small
                id="artist-copyright-remove-message"
                style="color: #b91c1c;"
                hidden
            >
                Image will be removed when you save changes.
            </small>
        </div>
    @endif
    
    <input
        type="hidden"
        name="remove_copyright_image"
        id="remove-artist-copyright-image"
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
                    old('IsPublished', $artist->IsPublished ?? 'NO') === 'YES'
                )
            >

            Published
        </label>
    </div>

   <div class="admin-field-wide">
        <button class="admin-button" type="submit">
            {{ $editing ? 'Save Changes' : 'Create Artist' }}
        </button>
    </div>
</form>

<script>
    (() => {
        const removeButton = document.getElementById(
            'remove-artist-copyright-button'
        );

        const removeInput = document.getElementById(
            'remove-artist-copyright-image'
        );

        const preview = document.getElementById(
            'artist-copyright-preview'
        );

        const message = document.getElementById(
            'artist-copyright-remove-message'
        );

        const fileInput = document.getElementById(
            'artist-copyright-image'
        );

        if (!removeButton) {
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
            }
        });

        if (removeInput.value === '1') {
            preview.hidden = true;
            message.hidden = false;
        }
    })();
</script>