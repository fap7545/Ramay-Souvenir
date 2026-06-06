<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductEditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can update an existing product.
     */
    public function test_admin_can_update_product(): void
    {
        // 1. Create an admin user
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // 2. Create a product
        $product = Product::create([
            'name'        => 'Original Name',
            'description' => 'Original Description',
            'price'       => 50000,
            'category'    => 'Tas Anak',
            'stock_type'  => 'ready',
            'stock'       => 10,
            'min_order'   => 1,
            'colors'      => ['Merah', 'Biru'],
            'variations'  => ['S', 'M'],
            'image_url'   => 'default.jpg',
        ]);

        // 3. Act as admin and update product
        $response = $this->actingAs($admin)
            ->post(route('admin.products.update', $product->id), [
                'name'        => 'Updated Name',
                'description' => 'Updated Description',
                'price'       => 75000,
                'category'    => 'Tas Custom Souvenir',
                'stock_type'  => 'preorder',
                'stock'       => 0,
                'min_order'   => 5,
                'colors'      => 'Kuning, Hijau',
                'variations'  => 'L, XL',
            ]);

        // 4. Assert redirect and session
        $response->assertRedirect(route('admin.products'));
        $response->assertSessionHas('success', 'Produk "Updated Name" berhasil diperbarui!');

        // 5. Assert database has the updated product
        $this->assertDatabaseHas('products', [
            'id'          => $product->id,
            'name'        => 'Updated Name',
            'description' => 'Updated Description',
            'price'       => 75000,
            'category'    => 'Tas Custom Souvenir',
            'stock_type'  => 'preorder',
            'stock'       => 0,
            'min_order'   => 5,
        ]);

        // Assert casting arrays
        $updatedProduct = Product::find($product->id);
        $this->assertEquals(['Kuning', 'Hijau'], $updatedProduct->colors);
        $this->assertEquals(['L', 'XL'], $updatedProduct->variations);
    }

    /**
     * Test validation requires name, price, category, stock_type.
     */
    public function test_update_product_validation(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $product = Product::create([
            'name'        => 'Original Name',
            'description' => 'Original Description',
            'price'       => 50000,
            'category'    => 'Tas Anak',
            'stock_type'  => 'ready',
            'stock'       => 10,
            'min_order'   => 1,
            'image_url'   => 'default.jpg',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.products.update', $product->id), [
                'name'        => '', // invalid empty
                'price'       => -10, // invalid negative
                'category'    => '', // invalid empty
                'stock_type'  => 'invalid_type', // invalid type
            ]);

        $response->assertSessionHasErrors(['name', 'price', 'category', 'stock_type']);
    }

    /**
     * Test non-admin cannot update product.
     */
    public function test_customer_cannot_update_product(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $product = Product::create([
            'name'        => 'Original Name',
            'description' => 'Original Description',
            'price'       => 50000,
            'category'    => 'Tas Anak',
            'stock_type'  => 'ready',
            'stock'       => 10,
            'min_order'   => 1,
            'image_url'   => 'default.jpg',
        ]);

        $response = $this->actingAs($customer)
            ->post(route('admin.products.update', $product->id), [
                'name'        => 'Hack Name',
                'price'       => 60000,
                'category'    => 'Tas Anak',
                'stock_type'  => 'ready',
            ]);

        $response->assertStatus(403);
    }
}
