@extends('layouts.app')

@section('content')
<h1>Меню</h1>
@forelse($items as $item)
    <p><a href="{{ route('items.order', $item) }}">{{ $item->title }}</a> — {{ $item->price }} руб.</p>
@empty
    <p>Список пока пуст.</p>
@endforelse
@endsection
