<?php

namespace App\Http\Controllers;

use App\Models\{Car, Client, Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function dashboard()
    {
        $sales = Order::with(['client', 'cars'])->latest('id')->get();
        foreach ($sales as $sale) {
            $sale->amount = $sale->cars->sum('price');
        }

        // Группируем готовые заказы, чтобы несколько машин считались одной покупкой.
        $byClient = $sales->groupBy('client_id');
        $people = Client::orderBy('name')->get();
        foreach ($people as $person) {
            $history = $byClient->get($person->id, collect());
            $person->visits = $history->count();
            $person->spent = $history->sum('amount');
        }
        $people = $people->sortByDesc('visits');
        $leaders = $people->where('visits', '>', 0)->sortByDesc('spent')->take(3);
        $average = $sales->avg('amount') ?? 0;
        $catalog = Car::orderByDesc('price')->orderBy('id')->get();
        $premium = $catalog->first();

        return view('dashboard', compact('sales', 'people', 'leaders', 'average', 'catalog', 'premium'));
    }

    public function customer(Request $request)
    {
        $request->merge(['email' => strtolower($request->string('email')->toString())]);
        Client::create($request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:200|unique:clients,email',
        ], [
            'name.*' => 'Укажите имя до 100 символов.',
            'email.unique' => 'Клиент с такой почтой уже есть.',
            'email.*' => 'Проверьте адрес почты.',
        ]));
        return redirect('/')->with('notice', 'Клиент добавлен.');
    }

    public function vehicle(Request $request)
    {
        $data = $request->validate([
            'model' => 'required|string|max:100',
            'price' => 'required|integer|between:1,99999999999',
        ], [
            'model.*' => 'Укажите модель до 100 символов.',
            'price.*' => 'Введите цену в целых рублях от 1 до 99 999 999 999.',
        ]);
        Car::create(['name' => $data['model'], 'price' => $data['price']]);
        return redirect('/')->with('notice', 'Модель добавлена в каталог.');
    }

    public function sale(Request $request)
    {
        $data = $request->validate([
            'buyer' => 'required|integer|exists:clients,id',
            'cars' => 'required|array|min:1',
            'cars.*' => 'integer|distinct|exists:cars,id',
        ], [
            'buyer.*' => 'Выберите покупателя.',
            'cars.*' => 'Выберите хотя бы одну машину без повторов.',
        ]);
        DB::transaction(function () use ($data) {
            $sale = Order::create(['client_id' => $data['buyer']]);
            $sale->cars()->attach($data['cars']);
        });
        return redirect('/')->with('notice', 'Заказ оформлен. Отчёты обновлены.');
    }
}
