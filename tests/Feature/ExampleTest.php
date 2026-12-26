<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Car, Client};

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_and_forms(): void
    {
        $this->withoutExceptionHandling();
        $this->seed();
        $page = $this->get('/')->assertOk();
        $this->assertEquals([3,2,1,1,1,0], $page->viewData('people')->pluck('visits')->all());
        $this->assertEquals([6200000,7900000,2800000,3400000,5100000,14300000,15400000,6200000], $page->viewData('sales')->pluck('amount')->all());
        $this->assertEquals([17500000,17100000,15400000], $page->viewData('leaders')->pluck('spent')->all());
        $this->assertEquals(7662500, $page->viewData('average'));
        $this->assertEquals('Nissan GT-R', $page->viewData('premium')->name);
        $customer = ['name'=>'Тест','email'=>'test@example.org'];
        $this->post('/customers',$customer)->assertRedirect('/');
        $this->post('/catalog',['model'=>'Новая','price'=>20000000])->assertRedirect('/');
        $sale = ['buyer'=>Client::max('id'),'cars'=>[1,Car::max('id')]];
        $this->post('/sales',$sale)->assertRedirect('/');
        $page = $this->get('/')->assertOk();
        $this->assertEquals(22800000, $page->viewData('leaders')->first()->spent);
        $this->assertEquals('Новая', $page->viewData('premium')->name);
        $this->withExceptionHandling();
        $this->post('/customers',$customer)->assertSessionHasErrors('email');
        $this->post('/sales',['buyer'=>1,'cars'=>[]])->assertSessionHasErrors('cars');
        $this->post('/sales',['buyer'=>1,'cars'=>[1,1]])->assertSessionHasErrors('cars.0');
        $this->assertDatabaseCount('orders',9);
    }
}
