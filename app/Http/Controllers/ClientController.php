<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RequestRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.index');
        }

        return view('client.index', ['items' => Item::orderBy('title')->get()]);
    }

    public function orderForm(Request $request, Item $item): View
    {
        abort_if($request->user()->is_admin, 403);

        return view('client.order', compact('item'));
    }

    public function store(Request $request, Item $item): RedirectResponse
    {
        abort_if($request->user()->is_admin, 403);
        $data = $request->validate(['delivery_address' => ['required', 'string', 'max:255']]);
        RequestRecord::create($data + [
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
            'item_title' => $item->title,
            'status' => 'Готовится',
        ]);

        return redirect()->route('home')->with('success', 'Заказ оформлен.');
    }

    public function admin(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.index', [
            'items' => Item::orderBy('title')->get(),
        ]);
    }
}
