@extends('layouts.admin')

@section('title', 'Menu Management | MIN AYEYAR')
@section('page_title', 'Menu Management')

@section('content')
<div class="menu-admin-page">

    <div class="menu-admin-top">
        <div>
            <h2>Menu Management</h2>
            <p>
                ဟင်းလျာအမည်၊ ဈေးနှုန်း၊ ပုံနှင့်
                ပြသမှုအခြေအနေများ စီမံရန်။
            </p>
        </div>

        <a href="{{ route('admin.menu-items.create') }}"
           class="menu-admin-add">
            <i class="fa-solid fa-plus"></i>
            ဟင်းလျာအသစ်ထည့်ရန်
        </a>
    </div>

    @if (session('success'))
        <div class="menu-admin-alert success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="menu-admin-alert error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="menu-admin-card">

        <div class="menu-admin-card-head">

            <form method="GET"
                  action="{{ route('admin.menu-items.index') }}"
                  class="menu-admin-search">

                <input type="search"
                       name="q"
                       value="{{ $search }}"
                       placeholder="ဟင်းလျာအမည် ရှာရန်..."
                       aria-label="Search menu items">

                <button type="submit">ရှာရန်</button>

                @if ($search !== '')
                    <a href="{{ route('admin.menu-items.index') }}">
                        ရှာဖွေမှုရှင်းရန်
                    </a>
                @endif
            </form>

            <span class="menu-admin-total">
                Total: {{ $items->total() }}
            </span>
        </div>

        <div class="table-responsive">

            <table class="table menu-admin-table">
                <thead>
                    <tr>
                        <th>ပုံ</th>
                        <th>ဟင်းလျာ</th>
                        <th>Category</th>
                        <th>ဈေးနှုန်း</th>
                        <th>ပြသမှု</th>
                        <th>လုပ်ဆောင်ချက်</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                @if (
                                    $item->image_path &&
                                    is_file(public_path($item->image_path))
                                )
                                    <img
                                        class="menu-admin-thumb"
                                        src="{{ asset($item->image_path) }}"
                                        alt="{{ $item->name }}">
                                @else
                                    <span class="menu-admin-no-image">
                                        No image
                                    </span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $item->name }}</strong>

                                <span class="menu-admin-sub">
                                    {{ $item->english_name }}
                                </span>

                                @if ($item->is_featured)
                                    <span class="menu-admin-signature">
                                        Signature
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $item->category?->name ?? '—' }}
                            </td>

                            <td class="menu-admin-price">
                                {{ number_format($item->price) }} MMK
                            </td>

                            <td>
                                <span class="menu-admin-status {{ $item->is_active ? 'active' : 'hidden' }}">
                                    {{ $item->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>

                            <td>
                                <div class="menu-admin-actions">

                                    <a class="menu-admin-edit"
                                       href="{{ route('admin.menu-items.edit', $item) }}">
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.menu-items.destroy', $item) }}"
                                        onsubmit="return confirm('ဤဟင်းလျာကို Database မှ အပြီးဖျက်မလား?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="menu-admin-delete"
                                                type="submit">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td class="menu-admin-empty" colspan="6">
                                ဟင်းလျာမရှိသေးပါ။
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        @if ($items->hasPages())
            <div class="menu-admin-pages">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>
@endsection

@push('styles')
<style>
.menu-admin-page {
    color: #47232B;
}

.menu-admin-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.menu-admin-top h2 {
    font-size: 25px;
    font-weight: 700;
    margin: 0 0 8px;
}

.menu-admin-top p {
    color: #81736B;
    font-size: 13px;
    margin: 0;
}

.menu-admin-add {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 12px 18px;
    border-radius: 5px;
    background: #47232B;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
}

.menu-admin-add:hover {
    background: #613640;
    color: #fff;
}

.menu-admin-alert {
    padding: 14px 18px;
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 13px;
}

.menu-admin-alert.success {
    background: #e5f4eb;
    color: #28774b;
}

.menu-admin-alert.error {
    background: #fbe8e8;
    color: #a44444;
}

.menu-admin-card {
    background: #fff;
    border: 1px solid #E8DBCA;
    border-radius: 8px;
    overflow: hidden;
}

.menu-admin-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 20px 24px;
    border-bottom: 1px solid #E8DBCA;
}

.menu-admin-search {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.menu-admin-search input {
    border: 1px solid #D9CABB;
    border-radius: 4px;
    padding: 10px 12px;
    min-width: 220px;
    max-width: 100%;
}

.menu-admin-search button {
    border: 0;
    border-radius: 4px;
    background: #B99A5B;
    padding: 10px 17px;
    color: #271a18;
    cursor: pointer;
}

.menu-admin-search a {
    color: #765D45;
    font-size: 12px;
}

.menu-admin-total {
    font-weight: 700;
    font-size: 12px;
    color: #765D45;
}

.menu-admin-table {
    vertical-align: middle;
    margin: 0;
}

.menu-admin-table th {
    background: #FAF7F1;
    color: #6b5c53;
    white-space: nowrap;
    font-size: 12px;
    padding: 14px 16px;
}

.menu-admin-table td {
    padding: 15px 16px;
    font-size: 12px;
    color: #534943;
    border-color: #F0E7DB;
}

.menu-admin-table td strong {
    display: block;
    color: #47232B;
    font-size: 13px;
}

.menu-admin-thumb {
    width: 80px;
    height: 63px;
    object-fit: cover;
    border-radius: 5px;
}

.menu-admin-no-image {
    display: inline-block;
    width: 80px;
    text-align: center;
    padding: 20px 4px;
    background: #F7F1E9;
    color: #A18D79;
    font-size: 10px;
    border-radius: 5px;
}

.menu-admin-sub {
    display: block;
    margin-top: 3px;
    color: #8a7f75;
    font-size: 11px;
}

.menu-admin-signature {
    display: inline-block;
    margin-top: 5px;
    font-size: 10px;
    color: #9a762e;
}

.menu-admin-price {
    white-space: nowrap;
    font-weight: 700;
}

.menu-admin-status {
    display: inline-block;
    border-radius: 20px;
    padding: 6px 11px;
    font-size: 11px;
    font-weight: 700;
}

.menu-admin-status.active {
    background: #e5f4eb;
    color: #28774b;
}

.menu-admin-status.hidden {
    background: #fbe8e8;
    color: #a44444;
}

.menu-admin-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.menu-admin-actions form {
    margin: 0;
}

.menu-admin-edit,
.menu-admin-delete {
    display: inline-block;
    text-decoration: none;
    border: 1px solid #B99A5B;
    background: #fff;
    color: #795824;
    padding: 8px 13px;
    border-radius: 4px;
    font-size: 11px;
    cursor: pointer;
}

.menu-admin-delete {
    color: #a44444;
    border-color: #dda9a9;
}

.menu-admin-delete:hover {
    background: #fbe8e8;
}

.menu-admin-edit:hover {
    background: #faf1de;
    color: #795824;
}

.menu-admin-empty {
    text-align: center;
    padding: 36px !important;
    color: #81736B !important;
}

.menu-admin-pages {
    padding: 20px 24px;
    border-top: 1px solid #E8DBCA;
    display: flex;
    justify-content: flex-end;
}

@media (max-width: 768px) {
    .menu-admin-top h2 {
        font-size: 21px;
    }

    .menu-admin-card-head {
        padding: 16px;
    }

    .menu-admin-pages {
        justify-content: center;
    }
}
</style>
@endpush
