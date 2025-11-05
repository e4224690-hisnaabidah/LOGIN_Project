<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ====== BERANDA ======
Route::get('/', fn() => view('beranda'))->name('beranda');

// ====== LOGIN ======
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', function (Request $request) {
    if ($request->username === 'admin' && $request->password === '12345') {
        return redirect()->route('produk');
    }
    return back()->with('error', 'Username atau Password salah!');
})->name('login.process');

// ====== PRODUK (10 BUAH) ======
Route::get('/produk', function () {
    $produk = [
        ['id'=>1,'nama'=>'Apel Fuji','harga'=>'Rp 35.000 / kg','foto'=>'images/apel_fuji.jpg','deskripsi'=>'Apel segar merah dengan rasa manis renyah.'],
        ['id'=>2,'nama'=>'Jeruk Medan','harga'=>'Rp 25.000 / kg','foto'=>'images/jeruk_medan.jpg','deskripsi'=>'Jeruk Medan manis segar kaya vitamin C.'],
        ['id'=>3,'nama'=>'Pisang Cavendish','harga'=>'Rp 20.000 / sisir','foto'=>'images/pisang_cavendish.jpg','deskripsi'=>'Pisang Cavendish lembut dan manis.'],
        ['id'=>4,'nama'=>'Anggur Merah','harga'=>'Rp 55.000 / kg','foto'=>'images/anggur_merah.jpg','deskripsi'=>'Anggur merah tanpa biji segar.'],
        ['id'=>5,'nama'=>'Semangka Merah','harga'=>'Rp 18.000 / kg','foto'=>'images/semangka_merah.jpg','deskripsi'=>'Semangka segar dan manis kaya air.'],
        ['id'=>6,'nama'=>'Mangga Harum Manis','harga'=>'Rp 28.000 / kg','foto'=>'images/mangga_harum.jpg','deskripsi'=>'Mangga harum manis legit dari Jawa.'],
        ['id'=>7,'nama'=>'Pepaya California','harga'=>'Rp 15.000 / buah','foto'=>'images/pepaya_california.jpg','deskripsi'=>'Pepaya manis lembut dan bergizi.'],
        ['id'=>8,'nama'=>'Melon Hijau','harga'=>'Rp 22.000 / kg','foto'=>'images/melon_hijau.jpg','deskripsi'=>'Melon segar manis cocok untuk jus.'],
        ['id'=>9,'nama'=>'Stroberi Bandung','harga'=>'Rp 45.000 / pack','foto'=>'images/stroberybandung.jpeg','deskripsi'=>'Stroberi segar dari dataran tinggi Bandung.'],
        ['id'=>10,'nama'=>'Kiwi Zespri','harga'=>'Rp 60.000 / pack','foto'=>'images/kiwizesperi.jpeg','deskripsi'=>'Kiwi impor segar tinggi vitamin C.'],
    ];
    return view('produk', compact('produk'));
})->name('produk');

// ====== DETAIL PRODUK ======
Route::get('/produk/{id}', function ($id) {
    $produk = collect([
        1 => [
            'nama' => 'Apel Fuji',
            'harga' => 'Rp 35.000 / kg',
            'foto' => 'images/apelfuji.jpeg',
            'deskripsi' => 'Apel segar merah dengan rasa manis renyah.'
        ],
        2 => [
            'nama' => 'Jeruk Medan',
            'harga' => 'Rp 25.000 / kg',
            'foto' => 'images/jerukmedan.jpeg',
            'deskripsi' => 'Jeruk Medan manis segar kaya vitamin C.'
        ],
        3 => [
            'nama' => 'Pisang Cavendish',
            'harga' => 'Rp 20.000 / sisir',
            'foto' => 'images/pisangcavendis..jpeg',
            'deskripsi' => 'Pisang Cavendish lembut dan manis.'
        ],
        4 => [
            'nama' => 'Anggur Merah',
            'harga' => 'Rp 45.000 / kg',
            'foto' => 'images/anggurmmerah..jpeg',
            'deskripsi' => 'Anggur merah tanpa biji segar.'
        ],
        5 => [
            'nama' => 'Semangka Merah',
            'harga' => 'Rp 18.000 / kg',
            'foto' => 'images/semangkamerah.jpeg',
            'deskripsi' => 'Semangka segar dan manis kaya air.'
        ],
        6 => [
            'nama' => 'Mangga Harum Manis',
            'harga' => 'Rp 28.000 / kg',
            'foto' => 'images/manggaharummanis.jpeg',
            'deskripsi' => 'Mangga harum manis legit dari Jawa.'
        ],
        7 => [
            'nama' => 'Pepaya California',
            'harga' => 'Rp 15.000 / buah',
            'foto' => 'images/pepayacalifornia.jpeg',
            'deskripsi' => 'Pepaya manis lembut dan bergizi.'
        ],
        8 => [
            'nama' => 'Melon Hijau',
            'harga' => 'Rp 22.000 / kg',
            'foto' => 'images/melonhijau.jpeg',
            'deskripsi' => 'Melon segar manis cocok untuk jus.'
        ],
        9 => [
            'nama' => 'Stroberi Bandung',
            'harga' => 'Rp 45.000 / pack',
            'foto' => 'images/stroberybandung.jpeg',
            'deskripsi' => 'Stroberi segar dari dataran tinggi Bandung.'
        ],
        10 => [
            'nama' => 'Kiwi Zespri',
            'harga' => 'Rp 60.000 / pack',
            'foto' => 'images/kiwizesperi.jpeg',
            'deskripsi' => 'Kiwi impor segar tinggi vitamin C.'
        ],
    ]);

    abort_if(!$produk->has($id), 404, 'Produk tidak ditemukan');
    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');


// ====== LOGOUT ======
Route::get('/logout', fn()=>redirect()->route('beranda'))->name('logout');
