<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\RajaOngkirService;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class TransaksiController extends BaseController
{
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        // Load helper otomatis untuk transaksi, angka, form, dan diskon
        helper(['number', 'form', 'DiskonHelper']);
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    /**
     * Menampilkan Halaman Keranjang Belanja
     */
    public function index()
    {  
        // Mengambil data belanjaan dari session native
        $cartItems = session()->get('native_cart') ?? [];
        
        // Hitung total harga belanjaan secara manual
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $data = [
            'items' => $cartItems, 
            'total' => $total 
        ];

        return view('v_keranjang', $data);
    }

    /**
     * Menambahkan Produk ke Dalam Keranjang Belanja
     */
    public function cart_add()
    {
        $id    = $this->request->getPost('id');
        $nama  = $this->request->getPost('nama');
        $harga = $this->request->getPost('harga');
        $foto  = $this->request->getPost('foto');

        // Ambil data keranjang lama dari session
        $cartItems = session()->get('native_cart') ?? [];

        // Buat unique rowid sebagai identifier item di keranjang
        $rowid = md5($id);

        // Jika produk sudah ada di keranjang, cukup tambahkan qty-nya
        if (isset($cartItems[$rowid])) {
            $cartItems[$rowid]['qty'] += 1;
            $cartItems[$rowid]['subtotal'] = $cartItems[$rowid]['qty'] * $cartItems[$rowid]['price'];
        } else {
            // Jika produk baru pertama kali dimasukkan
            $cartItems[$rowid] = [
                'rowid'    => $rowid,
                'id'       => $id,
                'name'     => $nama,
                'price'    => $harga,
                'qty'      => 1,
                'subtotal' => $harga,
                'options'  => [
                    'foto' => $foto
                ]
            ];
        }

        // Simpan array keranjang terbaru kembali ke Session
        session()->set('native_cart', $cartItems);
        
        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang. <a href="' . base_url('keranjang') . '">Lihat Keranjang</a>'
        );
        
        return redirect()->to(base_url('/'));
    } 

    /**
     * Memperbarui Jumlah (Qty) Produk di Keranjang
     */
    public function cart_edit()
    {
        $cartItems = session()->get('native_cart') ?? [];
        $i = 1;
        
        foreach ($cartItems as $rowid => $item) {
            $qty = (int)$this->request->getPost('qty' . $i++);
            
            if ($qty <= 0) {
                unset($cartItems[$rowid]); // Hapus otomatis jika diisi 0 atau minus
            } else {
                $cartItems[$rowid]['qty'] = $qty;
                $cartItems[$rowid]['subtotal'] = $qty * $item['price'];
            }
        }

        session()->set('native_cart', $cartItems);
        session()->setFlashdata('success', 'Keranjang berhasil diperbarui');
        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Menghapus Satu Item Produk dari Keranjang
     */
    public function cart_delete($rowid)
    {
        $cartItems = session()->get('native_cart') ?? [];
        if (isset($cartItems[$rowid])) {
            unset($cartItems[$rowid]);
        }

        session()->set('native_cart', $cartItems);
        session()->setFlashdata('success', 'Produk berhasil dihapus dari keranjang');
        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Mengosongkan Seluruh Isi Keranjang Belanja
     */
    public function cart_clear()
    {
        session()->remove('native_cart');
        session()->setFlashdata('success', 'Keranjang berhasil dikosongkan');
        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Halaman Checkout Pembayaran & Hitung Ongkir
     */
    public function checkout()
    {
        helper('DiskonHelper');
        $cartItems = session()->get('native_cart') ?? [];

        $service = new RajaOngkirService();
        $response = $service->getDestination('semarang');
        $response2 = $service->getCost('64999', '65042', '1000', 'jne');

        // Hitung subtotal dari session native
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        
        $diskon = $this->hitung_diskon($subtotal); 

        $data = [
            'items'     => $cartItems,
            'total'     => $subtotal,
            'diskon'    => $diskon, 
            'response'  => $response,
            'response2' => $response2
        ];

        return view('v_checkout', $data);
    }

    public function destinations()
    {
        $search = $this->request->getGet('q');

        $service = new RajaOngkirService();
        $response = $service->getDestination($search);

        $results = [];
        $data = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id'],
                'text' => $item['label']
            ];
        }

        return $this->response->setJSON([
            'results' => $results
        ]);
    }

    public function costs()
    {
        $destination = $this->request->getGet('destination');

        $service = new RajaOngkirService();
        $response = $service->getCost('64999', $destination, '1000', 'jne');

        $results = [];
        $data = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'service'     => $item['service'],
                'description' => $item['description'],
                'cost'        => $item['cost'],
                'etd'         => $item['etd']
            ];
        }

        return $this->response->setJSON([
            'results' => $results
        ]);
    }

    /**
     * Memproses Pembelian Belanjaan ke Database
     */
    public function buy()
    { 
        $cartItems = session()->get('native_cart') ?? [];

        if (empty($cartItems)) {
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $db->transStart(); 

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['qty'] * $item['price'];
        }

        $diskon = $this->hitung_diskon($subtotal); 
        $ongkir = (int) $this->request->getPost('ongkir');

        $transaction = [
            'username'    => $this->request->getPost('username'),
            'alamat'      => $this->request->getPost('alamat'),
            'ongkir'      => $ongkir,
            'diskon'      => $diskon, 
            'total_harga' => ($subtotal + $ongkir) - $diskon, 
            'status'      => 0, 
        ];

        // Insert ke tabel transaksi utama
        if (!$this->transactionModel->insert($transaction)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        $transactionId = $this->transactionModel->getInsertID();

        // Insert rincian produk ke tabel detail transaksi
        foreach ($cartItems as $item) {
            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0, 
                'subtotal_harga' => $item['qty'] * $item['price'] 
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        // Hapus session keranjang belanja setelah sukses melakukan checkout/pembelian
        session()->remove('native_cart');
        return redirect()->to(base_url());
    }

    /**
     * Menampilkan Riwayat Transaksi Pengguna
     */
    public function history()
    {
        $username = session()->get('username'); 
      
        $transactions = $this->transactionModel->where('username', $username)->findAll();
        $transactionIds = array_column($transactions, 'id');

        $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

        $data = [
            'username'     => $username,
            'transactions' => $transactions,
            'products'     => $products
        ]; 

        return view('v_history', $data);
    }

    /**
     * Fungsi Bantu Menghitung Diskon Pembelian
     */
    private function hitung_diskon(int $totalPembelian): int
    {
        $diskon = 0;
        if ($totalPembelian >= 500000) {
            $diskon = 50000;
        } elseif ($totalPembelian >= 250000) {
            $diskon = 20000;
        }
        return $diskon;
    }
}