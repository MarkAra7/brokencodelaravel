<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_view_with_products()
    {
        Product::factory()->count(3)->create();

        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertViewIs('products.index');
        $response->assertViewHas('products');
    }

    public function test_create_returns_view()
    {
        $response = $this->get('/products/create');
        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    public function test_store_creates_new_product()
    {
        $data = [
            'name' => 'Test Product',
            'quantity' => 10,
            'description' => 'Description text here'
        ];

        $response = $this->post('/products', $data);
        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['name' => 'Test Product']);
    }

    public function test_show_displays_product()
    {
        $product = Product::factory()->create();

        $response = $this->get('/products/'.$product->id);
        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertViewHas('product');
    }

    public function test_update_modifies_existing_product()
    {
        $product = Product::factory()->create();
        $data = ['name' => 'Updated Name', 'quantity' => 50, 'description' => 'Updated text'];

        $response = $this->put('/products/'.$product->id, $data);
        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['name' => 'Updated Name']);
    }

    public function test_destroy_deletes_product()
    {
        $product = Product::factory()->create();

        $response = $this->delete('/products/'.$product->id);
        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_store_returns_validation_error_if_missing_fields()
    {
        $data = [];
        $response = $this->post('/products', $data);
        $response->assertSessionHasErrors(['name', 'quantity', 'description']);
    }

    public function test_update_returns_validation_error_if_missing_fields()
    {
        $product = Product::factory()->create();
        $data = ['name' => '', 'quantity' => '', 'description' => ''];
        $response = $this->put('/products/'.$product->id, $data);
        $response->assertSessionHasErrors(['name', 'quantity', 'description']);
    }

    public function test_edit_returns_view_with_product()
    {
        $product = Product::factory()->create();
        $response = $this->get('/products/'.$product->id.'/edit');
        $response->assertStatus(200);
        $response->assertViewIs('products.edit');
        $response->assertViewHas('product');
    }

    public function test_show_returns_404_for_non_existent_product()
    {
        $response = $this->get('/products/999999');
        $response->assertStatus(404);
    }

    public function test_store_fails_with_duplicate_name()
    {
        $product = Product::factory()->create(['name' => 'UniqueProduct']);
        $data = [
            'name' => 'UniqueProduct',
            'quantity' => 10,
            'description' => 'Another product description',
        ];
        $response = $this->post('/products', $data);
        $response->assertSessionHasErrors('name');
    }

    public function test_index_contains_products()
    {
        Product::factory()->count(5)->create();
        $response = $this->get('/products');
        $response->assertViewHas('products', function ($products) {
            return $products->count() === 5;
        });
    }

   public function test_update_fails_with_invalid_data()
{
    $product = Product::factory()->create();

    $invalidDataSets = [
        ['name' => '', 'quantity' => 5, 'description' => 'desc'],
        ['name' => 'ValidName', 'quantity' => -5, 'description' => 'desc'],
        ['name' => 'ValidName', 'quantity' => 5, 'description' => ''],
    ];

    foreach ($invalidDataSets as $data) {
        $response = $this->from('/products/'.$product->id.'/edit')
                         ->put('/products/'.$product->id, $data);

        $response->assertRedirect('/products/'.$product->id);
        $response->assertSessionHasErrors();
    }
}

    public function test_destroy_returns_404_if_product_not_found()
    {
        $response = $this->delete('/products/9999999');
        $response->assertStatus(404);
    }

    public function test_edit_returns_404_if_product_not_found()
    {
        $response = $this->get('/products/9999999/edit');
        $response->assertStatus(404);
    }

    public function test_show_returns_product_if_exists()
    {
        $product = Product::factory()->create();
        $response = $this->get('/products/'.$product->id);
        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertViewHas('product', $product);
    }
}
