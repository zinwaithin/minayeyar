@extends('layouts.admin')

@section('title', (isset($menuItem) ? 'Edit Menu Item' : 'Add Menu Item') . ' | MIN AYEYAR')
@section('page_title', isset($menuItem) ? 'Edit Menu Item' : 'Add Menu Item')

@section('content')
@php
    $editing = isset($menuItem);

    $formAction = $editing
        ? route('admin.menu-items.update', $menuItem)
        : route('admin.menu-items.store');
@endphp

<div class="menu-edit-page">

    <div class="menu-edit-top">
        <div>
            <h2>
                {{ $editing ? 'Edit Menu Item' : 'Add New Menu Item' }}
            </h2>

            <p>
                ဟင်းလျာအချက်အလက်များ ပြင်ဆင်ပြီး Save လုပ်ပါ။
            </p>
        </div>

        <a href="{{ route('admin.menu-items.index') }}">
            ← Menu Management သို့ပြန်ရန်
        </a>
    </div>

    @if ($errors->any())
        <div class="menu-edit-errors" role="alert">
            <strong>အောက်ပါအချက်များကို စစ်ဆေးပေးပါ။</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        class="menu-edit-card"
        action="{{ $formAction }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @if ($editing)
            @method('PUT')
        @endif

        <div class="menu-edit-grid">

            <!-- CATEGORY -->
            <label>
                Category <span>*</span>

                <select name="menu_category_id" required>
                    <option value="">
                        Category ရွေးပါ
                    </option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(
                                (string) old(
                                    'menu_category_id',
                                    $editing
                                        ? $menuItem->menu_category_id
                                        : ''
                                ) === (string) $category->id
                            )
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <!-- PRICE -->
            <label>
                ဈေးနှုန်း (MMK) <span>*</span>

                <input
                    name="price"
                    type="number"
                    min="0"
                    max="100000000"
                    step="1"
                    required
                    value="{{ old(
                        'price',
                        $editing ? $menuItem->price : 0
                    ) }}"
                >
            </label>

            <!-- MYANMAR NAME -->
            <label>
                ဟင်းလျာအမည် (မြန်မာ) <span>*</span>

                <input
                    name="name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old(
                        'name',
                        $editing ? $menuItem->name : ''
                    ) }}"
                >
            </label>

            <!-- ENGLISH NAME -->
            <label>
                English Name <span>*</span>

                <input
                    name="english_name"
                    type="text"
                    maxlength="150"
                    required
                    value="{{ old(
                        'english_name',
                        $editing ? $menuItem->english_name : ''
                    ) }}"
                >
            </label>

            <!-- DESCRIPTION -->
            <label class="menu-edit-wide">
                Description

                <textarea
                    name="description"
                    rows="4"
                    maxlength="2000"
                >{{ old(
                    'description',
                    $editing ? $menuItem->description : ''
                ) }}</textarea>
            </label>

            <!-- SORT ORDER -->
            <label>
                Sort Order <span>*</span>

                <input
                    name="sort_order"
                    type="number"
                    min="0"
                    max="65535"
                    step="1"
                    required
                    value="{{ old(
                        'sort_order',
                        $editing ? $menuItem->sort_order : 0
                    ) }}"
                >

                <small>
                    Category တူရင် နံပါတ်ငယ်တဲ့
                    ဟင်းလျာက အရင်ပေါ်မယ်။
                </small>
            </label>

            <!-- IMAGE UPLOAD -->
            <label>
                Food Image — WebP Only (Max 2 MB)

                <input
                    name="image"
                    type="file"
                    accept="image/webp,.webp"
                >

                <small>
                    ပုံအသစ်မရွေးရင်
                    လက်ရှိပုံကို ဆက်သုံးမယ်။
                </small>
            </label>

            <!-- CURRENT IMAGE -->
            @if ($editing && $menuItem->image_path)

                <div class="menu-edit-wide menu-edit-current">

                    <strong>Current Image</strong>

                    @if (is_file(public_path($menuItem->image_path)))

                        <img
                            src="{{ asset($menuItem->image_path) }}"
                            alt="{{ $menuItem->name }}"
                        >

                    @else

                        <small>
                            Image File မတွေ့ပါ —
                            {{ $menuItem->image_path }}
                        </small>

                    @endif

                    <label class="menu-edit-check">

                        <input
                            type="checkbox"
                            name="remove_image"
                            value="1"
                            @checked(old('remove_image', false))
                        >

                        လက်ရှိပုံကို ဖယ်ရန်

                    </label>

                </div>

            @endif

            <!-- SETTINGS -->
            <div class="menu-edit-wide menu-edit-flags">

                <!-- SIGNATURE DISH -->
                <label class="menu-edit-check">

                    <input
                        type="hidden"
                        name="is_featured"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(old(
                            'is_featured',
                            $editing
                                ? $menuItem->is_featured
                                : false
                        ))
                    >

                    Signature Dish Badge ပြမယ်

                </label>

                <!-- VISIBILITY -->
                <label class="menu-edit-check">

                    <input
                        type="hidden"
                        name="is_active"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old(
                            'is_active',
                            $editing
                                ? $menuItem->is_active
                                : true
                        ))
                    >

                    Frontend Menu မှာ ပြမယ် (Visible)

                </label>

            </div>

        </div>

        <!-- FORM ACTIONS -->
        <div class="menu-edit-footer">

            <a
                href="{{ route('admin.menu-items.index') }}"
                class="menu-edit-cancel"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="menu-edit-save"
            >
                {{ $editing ? 'Save Changes' : 'Add Menu Item' }}
            </button>

        </div>

    </form>

</div>
@endsection


@push('styles')
<style>

.menu-edit-page {
    max-width: 1000px;
    color: #47232B;
}

.menu-edit-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}

.menu-edit-top h2 {
    font-size: 25px;
    font-weight: 700;
    margin: 0 0 8px;
}

.menu-edit-top p {
    margin: 0;
    color: #81736B;
    font-size: 13px;
}

.menu-edit-top a {
    font-size: 12px;
    color: #977342;
    text-decoration: none;
}

.menu-edit-card {
    background: #FFFFFF;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    padding: 30px;
}

.menu-edit-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.menu-edit-grid > label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #5D4945;
}

.menu-edit-grid label span {
    color: #A44444;
}

.menu-edit-grid input:not([type=checkbox]),
.menu-edit-grid select,
.menu-edit-grid textarea {
    display: block;
    margin-top: 8px;
    padding: 12px 13px;
    width: 100%;
    border: 1px solid #DED0C3;
    border-radius: 4px;
    background: #FFFFFF;
    color: #3B3030;
    font-size: 13px;
    font-weight: 400;
}

.menu-edit-grid textarea {
    resize: vertical;
}

.menu-edit-grid small {
    display: block;
    margin-top: 7px;
    color: #8B7B6D;
    font-size: 11px;
    line-height: 1.6;
}

.menu-edit-wide {
    grid-column: 1 / -1;
}

.menu-edit-current {
    border: 1px dashed #D9C5A3;
    background: #FCF8F1;
    padding: 16px;
    border-radius: 6px;
}

.menu-edit-current strong {
    display: block;
    margin-bottom: 12px;
    font-size: 13px;
}

.menu-edit-current img {
    display: block;
    width: 180px;
    max-width: 100%;
    height: 130px;
    object-fit: cover;
    border-radius: 5px;
    margin-bottom: 12px;
}

.menu-edit-flags {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.menu-edit-check {
    display: flex !important;
    align-items: center;
    gap: 9px;
    font-size: 13px !important;
    font-weight: 400 !important;
}

.menu-edit-check input[type=checkbox] {
    width: 17px;
    height: 17px;
    accent-color: #47232B;
    flex: 0 0 auto;
}

.menu-edit-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid #E8DBCA;
}

.menu-edit-cancel,
.menu-edit-save {
    padding: 11px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
}

.menu-edit-cancel {
    border: 1px solid #D8C8B6;
    color: #765D45;
    background: #FFFFFF;
}

.menu-edit-save {
    background: #47232B;
    color: #FFFFFF;
    border: 1px solid #47232B;
    cursor: pointer;
}

.menu-edit-save:hover {
    background: #613640;
}

.menu-edit-errors {
    background: #FBE8E8;
    color: #A44444;
    padding: 18px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 12px;
}

.menu-edit-errors ul {
    margin: 10px 0 0;
}

@media (max-width: 767px) {

    .menu-edit-card {
        padding: 18px;
    }

    .menu-edit-grid {
        grid-template-columns: 1fr;
    }

    .menu-edit-wide {
        grid-column: auto;
    }

    .menu-edit-top h2 {
        font-size: 21px;
    }

}

</style>
@endpush
