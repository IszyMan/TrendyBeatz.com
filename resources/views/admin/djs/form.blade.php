@php
    $editing = $dj !== null;
@endphp

<form
    class="admin-panel admin-form-grid"
    method="POST"
    enctype="multipart/form-data"
    action="{{ $editing
        ? route('admin.djs.update', $dj->id)
        : route('admin.djs.store') }}"
>
    @csrf

    @if ($editing)
        @method('PUT')
    @endif

    <label class="admin-field">
        DJ name

        <input
            type="text"
            name="dj_name"
            maxlength="191"
            value="{{ old('dj_name', $dj->name ?? '') }}"
            required
        >
    </label>

    <label class="admin-field">
        Full name

        <input
            type="text"
            name="fullname"
            maxlength="191"
            value="{{ old('fullname', $dj->full_name ?? '') }}"
        >
    </label>

    <label class="admin-field">
        Country

        <select name="country_id">
            <option
                value=""
                @selected(old('country_id', $dj->country_key ?? '') === '')
            >
                Choose country
            </option>

            @foreach ([
                'naija' => 'Naija',
                'ghana' => 'Ghana',
                'african' => 'African',
            ] as $value => $label)
                <option
                    value="{{ $value }}"
                    @selected(
                        old('country_id', $dj->country_key ?? '') === $value
                    )
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="admin-field admin-field-wide">
        DJ biography

        <textarea
            name="place_of_birth"
            rows="10"
            placeholder="Write the DJ biography..."
        >{{ old('place_of_birth', $dj->place_of_birth ?? '') }}</textarea>
    </label>

    <label class="admin-field admin-field-wide">
        DJ photo

        <input
            type="file"
            name="photo_upload"
            accept="image/jpeg,image/png,image/webp,image/gif"
        >

        @if ($editing && filled($dj->profile_img))
            <small>
                Current image: {{ $dj->profile_img }}
            </small>
        @endif
    </label>
    
    <br>
    <label class="admin-field admin-field-wide">
        
        <span style="color:red"> DJ COPYRIGHT PERMISSION IMAGE</span>
    
        <input
            type="file"
            id="dj-copyright-image"
            name="copyright_image"
            accept="image/jpeg,image/png,image/webp"
        >
    
        <small>
            This copyright permission will apply to the DJ's
            mixtapes that do not have their own copyright image.
        </small>
    </label>
    
    <input
        type="hidden"
        name="remove_copyright_image"
        id="remove-dj-copyright-image"
        value="{{ old('remove_copyright_image', 0) }}"
    >
    
    @if ($editing && filled($dj->copyright_image ?? null))
        <div class="admin-field admin-field-wide">
            <div
                id="dj-copyright-preview"
                style="position: relative; width: 90px;"
            >
                <img
                    src="{{ asset('images/copyright/' . basename($dj->copyright_image)) }}"
                    alt="DJ copyright permission"
                    style="
                        display: block;
                        width: 90px;
                        height: 90px;
                        object-fit: contain;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                    "
                >
    
                <button
                    type="button"
                    id="remove-dj-copyright-button"
                    title="Remove copyright image"
                    aria-label="Remove copyright image"
                    style="
                        position: absolute;
                        top: -7px;
                        right: -7px;
                        width: 22px;
                        height: 22px;
                        background: #dc2626;
                        color: #fff;
                        border: none;
                        border-radius: 50%;
                        font-size: 18px;
                        line-height: 20px;
                        padding: 0;
                        cursor: pointer;
                    "
                >&times;</button>
            </div>
    
            <small
                id="dj-copyright-remove-message"
                style="color: #b91c1c;"
                hidden
            >
                Image will be removed when you save changes.
            </small>
        </div>
    @endif

    <input type="hidden" name="IsPublished" value="NO">

    <div class="admin-checks admin-field-wide">
        <label>
            <input
                type="checkbox"
                name="IsPublished"
                value="YES"
                @checked(
                    old('IsPublished', $dj->IsPublished ?? 'NO') === 'YES'
                )
            >

            Published
        </label>
    </div>

    <div class="admin-field-wide">
        <button class="admin-button" type="submit">
            {{ $editing ? 'Save Changes' : 'Create DJ' }}
        </button>
    </div>
</form>


<script>
    (() => {
        const removeButton = document.getElementById(
            'remove-dj-copyright-button'
        );

        const removeInput = document.getElementById(
            'remove-dj-copyright-image'
        );

        const preview = document.getElementById(
            'dj-copyright-preview'
        );

        const message = document.getElementById(
            'dj-copyright-remove-message'
        );

        const fileInput = document.getElementById(
            'dj-copyright-image'
        );

        if (!removeButton) return;

        removeButton.addEventListener('click', () => {
            removeInput.value = '1';
            preview.hidden = true;
            message.hidden = false;
            fileInput.value = '';
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                removeInput.value = '0';
                preview.hidden = true;
                message.hidden = true;
            }
        });

        if (removeInput.value === '1') {
            preview.hidden = true;
            message.hidden = false;
        }
    })();
</script>