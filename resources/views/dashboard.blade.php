<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Драйв · Продажи автосалона</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f5f8;color:#182639;font:15px/1.5 "Segoe UI",sans-serif;font-variant-numeric:tabular-nums}
main,nav{width:min(1180px,93%);margin:auto}header{background:#122337;color:white}nav,.row,.line{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
nav{padding:18px 0}nav strong{font:bold italic 23px Arial;letter-spacing:1px}i{color:#74e7bc}a{color:inherit;text-decoration:none}nav a{font-size:14px;color:#deebf6}nav a:hover{text-decoration:underline}
h1{font-size:clamp(26px,4vw,36px);letter-spacing:-1px;margin:0}h2{font-size:19px;margin:0 0 16px}.row{margin:30px 0 20px}
button,input,select{font:inherit;border:1px solid #ccd4df;padding:11px 15px;border-radius:9px;background:white;color:inherit}button{cursor:pointer;font-weight:600}button:hover{border-color:#008160}.primary{background:#006c54;color:white;border:1px solid transparent}.primary:hover{background:#005342}
.grid,.stats,aside{display:grid;gap:18px}.stats{grid-template-columns:repeat(3,1fr);margin-bottom:18px}.grid{grid-template-columns:1.55fr 1fr;align-items:start;margin-bottom:50px}
article,section{background:white;border:1px solid #dfe5ec;border-radius:16px;padding:22px;min-width:0}article{display:grid;gap:5px;color:#59697c}article b{font-size:clamp(21px,2.1vw,30px);color:#152a42}article:first-child{background:#143249;color:#c2d6e5}article:first-child b{color:#83f4c8}
small{display:block;color:#637488;font-size:13px;font-weight:400;overflow-wrap:anywhere}article:first-child small{color:inherit}
.line{padding:13px 0;border-top:1px solid #edf0f4;flex-wrap:nowrap}.line:last-child{padding-bottom:0}.line>span{flex:1;min-width:0;overflow-wrap:anywhere}.rank{padding:5px 11px;background:#dff8ef;border-radius:8px;color:#006c54}
aside{min-width:0}table{width:100%;border-collapse:collapse;text-align:left}th{font-weight:500;font-size:13px;color:#65758a}td,th{padding:15px 6px;border-bottom:1px solid #e8ecf1}td:last-child,th:last-child{text-align:right;white-space:nowrap}td:first-child{color:#637488}td:nth-child(2){overflow-wrap:anywhere}tr:last-child td{border:0}
dialog{border:none;border-radius:18px;width:min(460px,94%);padding:24px;color:inherit}dialog::backdrop{background:#08172699}form,label{display:grid;gap:8px}form{gap:16px}input,select{width:100%}input[type=checkbox]{width:auto;accent-color:#00775b}.models{max-height:34vh;overflow:auto}.models label{display:flex;align-items:center;padding:9px 0}.models b{margin-left:auto;white-space:nowrap}p{padding:12px;background:#d9f6ec;border-radius:10px}.error{background:#ffe5df}
@media(max-width:900px){.grid{grid-template-columns:1fr}.stats{gap:8px}article,section{padding:15px}}
@media(max-width:650px){.stats{grid-template-columns:1fr}article{gap:0}.row h1{width:100%}button{padding:9px;font-size:14px}.row{gap:6px}table{font-size:13px}td,th{padding:12px 3px}td:first-child,th:first-child{display:none}nav{gap:10px}nav strong{margin-right:auto}nav a{font-size:12px}}
</style>
<body>
@php($rub = fn($n) => number_format($n,0,',',' ').' ₽')
<header><nav><strong><i>///</i> ДРАЙВ</strong><a href="#sales">Заказы</a><a href="#clients">Клиенты</a><a href="#cars">Каталог</a></nav></header>
<main>
<div class="row"><h1>Продажи автосалона</h1>
<div><button onclick="customer.showModal()">+ Клиент</button>
<button onclick="vehicle.showModal()">+ Авто</button>
<button class="primary" onclick="purchase.showModal()">+ Новый заказ</button></div></div>
@if(session('notice'))<p role="status">{{ session('notice') }}</p>@endif
@if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
<div class="stats">
<article>Выручка<b>{{ $rub($sales->sum('amount')) }}</b><small>Заказов за всё время — {{ count($sales) }}</small></article>
<article>Средний чек<b>{{ $rub($average) }}</b><small>На один заказ</small></article>
<article>Самая дорогая модель<b>{{ $premium?->name ?? '—' }}</b><small>{{ $premium ? $rub($premium->price) : 'Каталог пуст' }}</small></article>
</div>
<div class="grid">
<aside>
<section id="sales"><h2>История заказов</h2>
<table><thead><tr><th>№</th><th>Покупатель и автомобили</th><th>Сумма</th></tr></thead><tbody>
@forelse($sales as $sale)
<tr><td>{{ $sale->id }}</td><td><b>{{ $sale->client->name }}</b><small>{{ $sale->cars->pluck('name')->join(' · ') }}</small></td><td><b>{{ $rub($sale->amount) }}</b></td></tr>
@empty
<tr><td colspan="3">Пока нет заказов</td></tr>
@endforelse
</tbody></table></section>
<section id="cars"><h2>Каталог автомобилей</h2>
@forelse($catalog as $car)
<div class="line"><span>{{ $car->name }}</span><b>{{ $rub($car->price) }}</b></div>
@empty
Добавьте первую модель
@endforelse
</section></aside>
<aside>
<section><h2>Топ-3 по сумме покупок</h2>
@forelse($leaders as $leader)
<div class="line"><b class="rank">{{ $loop->iteration }}</b><span>{{ $leader->name }}</span><b>{{ $rub($leader->spent) }}</b></div>
@empty
Пока нет покупок
@endforelse
</section>
<section id="clients"><h2>Клиенты и число заказов</h2>
@forelse($people as $person)
<div class="line"><span>{{ $person->name }}<small>{{ $person->email }}</small></span><b>{{ $person->visits }}</b></div>
@empty
Добавьте первого клиента
@endforelse
</section></aside></div>
@foreach(['customer'=>['Новый клиент','customers'], 'vehicle'=>['Новый автомобиль','catalog'], 'purchase'=>['Новый заказ','sales']] as $id=>[$title,$path])
<dialog id="{{ $id }}" aria-label="{{ $title }}"><h2>{{ $title }}</h2>
<form method="post" action="{{ url($path) }}">
@csrf
@if($id==='customer')
<label>Имя<input name="name" required maxlength="100" value="{{ old('name') }}"></label>
<label>Электронная почта<input type="email" name="email" required maxlength="200" value="{{ old('email') }}"></label>
@elseif($id==='vehicle')
<label>Марка и модель<input name="model" required maxlength="100" value="{{ old('model') }}"></label>
<label>Цена в рублях<input type="number" name="price" required min="1" max="99999999999" value="{{ old('price') }}"></label>
@else
<label>Покупатель<select name="buyer" required><option value="">Выберите клиента</option>
@foreach($people as $person)
<option value="{{ $person->id }}">{{ $person->name }} · {{ $person->email }}</option>
@endforeach
</select></label>
<div class="models">
@foreach($catalog as $car)
<label><input type="checkbox" name="cars[]" value="{{ $car->id }}" data-price="{{ $car->price }}">{{ $car->name }}<b>{{ $rub($car->price) }}</b></label>
@endforeach
</div>
<strong>Итого <output>0 ₽</output></strong>
@endif
<div class="line"><button type="button" onclick="this.closest('dialog').close()">Отмена</button><button class="primary">{{ $id==='purchase' ? 'Оформить заказ' : 'Сохранить' }}</button></div>
</form></dialog>
@endforeach
</main>
<script>
const basket = document.querySelector('.models');
basket.onchange = () => {
 const chosen = [...basket.querySelectorAll(':checked')];
 const sum = chosen.reduce((total,item)=>total + Number(item.dataset.price),0);
 document.querySelector('output').textContent = sum.toLocaleString('ru-RU')+' ₽';
};
</script>
</body></html>
