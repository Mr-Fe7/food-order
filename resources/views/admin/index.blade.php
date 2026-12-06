@extends('layouts.app')

@section('content')
<h1>Панель администратора</h1>
<p>Добавление и удаление блюд, просмотр заказов и изменение статусов пока не реализованы.</p>
<h2>Меню</h2>
@forelse($items as $item)
    <p>{{ $item->title }} — {{ $item->price }} руб.</p>
@empty
    <p>Список пока пуст.</p>
@endforelse
@endsection
