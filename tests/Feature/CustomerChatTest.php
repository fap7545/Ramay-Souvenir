<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CustomerChatTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access customer chats.
     */
    public function test_guest_cannot_access_customer_chats(): void
    {
        $response = $this->get(route('customer.chats'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test customer can access their chats list.
     */
    public function test_customer_can_access_own_chats_list(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)
            ->get(route('customer.chats'));

        $response->assertStatus(200);
    }

    /**
     * Test customer can access their own chat messages API, but not others.
     */
    public function test_customer_chat_authorization(): void
    {
        $customer1 = User::factory()->create(['role' => 'customer']);
        $customer2 = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Create an order for customer1
        $order = Order::create([
            'customer_name' => 'Customer 1',
            'user_id' => $customer1->id,
            'status' => 'Dikemas',
            'total_price' => 100000,
        ]);

        // Add a message
        Message::create([
            'order_id' => $order->id,
            'sender' => 'customer',
            'message' => 'Hello Admin',
        ]);

        // Customer 1 should be authorized
        $response1 = $this->actingAs($customer1)
            ->get(route('chat.messages', $order->id));
        $response1->assertStatus(200);
        $response1->assertJsonFragment([
            'message' => 'Hello Admin',
        ]);

        // Customer 2 should be unauthorized (403)
        $response2 = $this->actingAs($customer2)
            ->get(route('chat.messages', $order->id));
        $response2->assertStatus(403);

        // Admin should be authorized
        $response3 = $this->actingAs($admin)
            ->get(route('chat.messages', $order->id));
        $response3->assertStatus(200);
    }

    /**
     * Test admin updating status automatically posts system message.
     */
    public function test_admin_status_update_sends_system_message(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $order = Order::create([
            'customer_name' => 'Customer Test',
            'user_id' => $customer->id,
            'status' => 'Dikemas',
            'total_price' => 50000,
        ]);

        // Advance status from Dikemas to Diproses Penjahit
        $response = $this->actingAs($admin)
            ->post(route('admin.order.updateStatus', $order->id), [
                'status' => 'Diproses Penjahit',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'Diproses Penjahit',
        ]);

        // Verify system message exists in the database
        $this->assertDatabaseHas('messages', [
            'order_id' => $order->id,
            'sender' => 'system',
            'message' => 'Status pesanan Anda diperbarui dari [Dikemas] menjadi [Diproses Penjahit].',
        ]);
    }

    /**
     * Test the entire two-step FSM workflow and payment validation.
     */
    public function test_two_step_payment_verification_flow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        // 1. Initial order starts in Menunggu Verifikasi
        $order = Order::create([
            'customer_name' => 'Customer Verification Test',
            'user_id' => $customer->id,
            'status' => 'Menunggu Verifikasi',
            'total_price' => 100000,
            'shipping_cost' => 0,
            'payment_status' => 'unpaid',
        ]);

        // 2. Admin verifies order and specifies cargo shipping cost
        $responseVerify = $this->actingAs($admin)
            ->post(route('admin.order.verify', $order->id), [
                'shipping_cost' => 25000,
            ]);

        $responseVerify->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'Menunggu Pembayaran',
            'shipping_cost' => 25000,
            'total_price' => 125000,
        ]);

        // 3. Customer uploads payment proof (chooses DP 50%)
        $file1 = UploadedFile::fake()->image('payment1.jpg');
        $responseUploadProof = $this->actingAs($customer)
            ->post(route('chat.payment', $order->id), [
                'bukti_transfer' => $file1,
                'payment_type' => 'dp',
            ]);

        $responseUploadProof->assertRedirect();
        
        $order->refresh();
        $this->assertEquals('Menunggu Konfirmasi Pembayaran', $order->status);
        $this->assertEquals('pending_dp', $order->payment_status);
        $this->assertEquals('dp', $order->payment_type);
        $this->assertNotNull($order->bukti_transfer);

        // 4. Admin confirms payment
        $responseConfirm = $this->actingAs($admin)
            ->post(route('admin.order.confirmPayment', $order->id));

        $responseConfirm->assertRedirect(route('admin.dashboard'));
        
        $order->refresh();
        $this->assertEquals('Dikemas', $order->status);
        $this->assertEquals('dp_paid', $order->payment_status);

        // 5. Admin advances to Diproses Penjahit
        $this->actingAs($admin)
            ->post(route('admin.order.updateStatus', $order->id), [
                'status' => 'Diproses Penjahit',
            ]);

        // 6. Admin advances to Diproses Finishing
        $this->actingAs($admin)
            ->post(route('admin.order.updateStatus', $order->id), [
                'status' => 'Diproses Finishing',
            ]);

        // 7. Customer uploads pelunasan proof (since they chose DP)
        $file2 = UploadedFile::fake()->image('payment2.jpg');
        $responseUploadPelunasan = $this->actingAs($customer)
            ->post(route('chat.payment', $order->id), [
                'bukti_transfer' => $file2,
            ]);

        $responseUploadPelunasan->assertRedirect();
        
        $order->refresh();
        $this->assertEquals('pending_lunas', $order->payment_status);
        $this->assertNotNull($order->bukti_transfer_pelunasan);

        // 8. Admin confirms pelunasan
        $responseConfirmPelunasan = $this->actingAs($admin)
            ->post(route('admin.order.confirmPayment', $order->id));

        $responseConfirmPelunasan->assertRedirect(route('admin.dashboard'));
        
        $order->refresh();
        $this->assertEquals('lunas', $order->payment_status);

        // 9. Admin ships the order with resi number
        $responseShip = $this->actingAs($admin)
            ->post(route('admin.order.updateStatus', $order->id), [
                'status' => 'Dikirim',
                'resi_number' => 'RESI-TEST-999',
            ]);

        $responseShip->assertRedirect(route('admin.dashboard'));
        
        $order->refresh();
        $this->assertEquals('Dikirim', $order->status);
        $this->assertEquals('RESI-TEST-999', $order->resi_number);

        // Clean up created files in tests
        $path1 = public_path('uploads/' . $order->bukti_transfer);
        $path2 = public_path('uploads/' . $order->bukti_transfer_pelunasan);
        if (file_exists($path1)) {
            @unlink($path1);
        }
        if (file_exists($path2)) {
            @unlink($path2);
        }
    }
}
