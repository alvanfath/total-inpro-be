<?php

use App\Models\TblNama;
use App\Models\TblTransaksi;
use App\Models\TblTree;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user nama api can retrieve all, search and paginate', function () {
    // Seed test data
    TblNama::create(['nama' => 'Albert']);
    TblNama::create(['nama' => 'Alvin']);
    TblNama::create(['nama' => 'Budi']);
    TblNama::create(['nama' => 'Charlie']);

    // Retrieve all (no page/size parameters)
    $response = $this->getJson('/api/user/nama');
    $response->assertStatus(200)
        ->assertJsonCount(4, 'data')
        ->assertJsonStructure(['success', 'data', 'total']);

    // Search by name
    $response = $this->getJson('/api/user/nama?search=Al');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['nama' => 'Albert'])
        ->assertJsonFragment(['nama' => 'Alvin']);

    // Paginate default (size = 10, default page is 1)
    $response = $this->getJson('/api/user/nama?page=1');
    $response->assertStatus(200)
        ->assertJsonCount(4, 'data')
        ->assertJsonStructure(['success', 'data', 'meta' => ['current_page', 'last_page', 'per_page', 'total']]);

    // Paginate custom size
    $response = $this->getJson('/api/user/nama?page=1&size=2');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.current_page', 1)
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.total', 4);
});

test('transaksi api can create with auto sequence, retrieve and search', function () {
    // 1. Create a transaction for Oct 21, 2021
    $response = $this->postJson('/api/transaksi', [
        'tanggal' => '2021-10-21 14:00:00'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.no_transaksi', 'MSK/2110/01');

    // 2. Create another transaction in same month -> sequence should increment to 02
    $response = $this->postJson('/api/transaksi', [
        'tanggal' => '2021-10-25 15:30:00'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.no_transaksi', 'MSK/2110/02');

    // 3. Create transaction in different month -> sequence should reset to 01
    $response = $this->postJson('/api/transaksi', [
        'tanggal' => '2021-11-01 09:00:00'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.no_transaksi', 'MSK/2111/01');

    // 4. Retrieve all transactions
    $response = $this->getJson('/api/transaksi');
    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');

    // 5. Search transactions
    $response = $this->getJson('/api/transaksi?search=MSK/2110');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data');

    // 6. Paginate transactions
    $response = $this->getJson('/api/transaksi?page=1&size=2');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 3);
});

test('tree api can retrieve, search and search by fullpath', function () {
    TblTree::create([
        'parent' => 'Root',
        'child' => 'FolderA',
        'full_path' => '/Root/FolderA'
    ]);
    TblTree::create([
        'parent' => 'FolderA',
        'child' => 'FolderB',
        'full_path' => '/Root/FolderA/FolderB'
    ]);

    // Retrieve all
    $response = $this->getJson('/api/tree');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data');

    // Search specifically fullpath via custom endpoint
    $response = $this->getJson('/api/tree/search?full_path=FolderB');
    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['full_path' => '/Root/FolderA/FolderB']);

    // Check with missing query parameter on searchFullPath
    $response = $this->getJson('/api/tree/search');
    $response->assertStatus(400);
});

test('tree api can create root and child nodes', function () {
    // 1. Create root node (parent is null)
    $response = $this->postJson('/api/tree', [
        'parent' => null,
        'child' => 'Root'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.parent', null)
        ->assertJsonPath('data.child', 'Root')
        ->assertJsonPath('data.full_path', '/Root');

    // 2. Create child node under /Root
    $response = $this->postJson('/api/tree', [
        'parent' => '/Root',
        'child' => 'FolderA'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.parent', 'Root')
        ->assertJsonPath('data.child', 'FolderA')
        ->assertJsonPath('data.full_path', '/Root/FolderA');

    // 3. Try creating child node under non-existent parent
    $response = $this->postJson('/api/tree', [
        'parent' => '/Root/NonExistent',
        'child' => 'FolderB'
    ]);
    $response->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Parent path tidak ditemukan: /Root/NonExistent');

    // 4. Try creating another child under /Root (parent already has child constraint)
    $response = $this->postJson('/api/tree', [
        'parent' => '/Root',
        'child' => 'FolderB'
    ]);
    $response->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Parent ini sudah memiliki child (parent harus unik)');

    // 5. Creating child with duplicate child name under a different parent is allowed
    $response = $this->postJson('/api/tree', [
        'parent' => null,
        'child' => 'FolderA'
    ]);
    $response->assertStatus(201)
        ->assertJsonPath('data.parent', null)
        ->assertJsonPath('data.child', 'FolderA')
        ->assertJsonPath('data.full_path', '/FolderA');
});
