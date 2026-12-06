@extends('layouts.app')

@section('content')
    <h1>Заказ</h1>
    <p>{{ $item->title }} — {{ $item->price }} руб.</p>

    <form method="post" action="{{ route('items.store', $item) }}">
        @csrf
        <p><label>Адрес доставки <input name="delivery_address" value="{{ old('delivery_address') }}" required></label></p>
        <button>Оформить</button>
    </form>
@endsection
