<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NinjarestapiController extends Controller
{
    public static function getRandomQuotes() {
        
        // Retrieve API key from environment variables
        $apiKey = "SeRcXzmND67iPSwpcAd3wjVd4PayBOPlHmG218WC";
        $apiUrl = 'https://api.api-ninjas.com/v2/randomquotes?category=happiness&categories=education';
        // 1. Tentukan tanggal hari ini
        $today = Carbon::today()->format('Y-m-d');

        // 2. Cek apakah quote untuk hari ini sudah ada di database
        $quote = Quote::where('date', $today)->first();
        // dd($quote);
        // 3. Jika TIDAK ada (cache miss), ambil dari API Eksternal
        if (!$quote) {
            try {
                // 1. Lakukan request ke API
                $response = Http::withHeaders([
                    'X-Api-Key' => $apiKey
                ])->get($apiUrl);
            
                // 2. Cek apakah request berhasil (Status code 200-299)
                if ($response->successful()) {
                    
                    // Mengubah body response menjadi Array PHP
                    $data = $response->json(); 
            
                    // 3. Validasi: Pastikan data tidak kosong dan index ke-0 tersedia
                    if (!empty($data) && isset($data[0])) {
                        
                        // Ekstrak data spesifik yang Anda butuhkan
                        $quoteText = $data[0]['quote'];
                        $quoteAuthor = $data[0]['author'];
                        $quote = Quote::create([
                            'quote' => $quoteText,
                            'author' => $quoteAuthor,
                            'date' => $today
                        ]);
            
                        // OPSI A: Jika ingin mengembalikan response JSON yang rapi
                        return response()->json([
                            'status' => 'success',
                            'quote' => $quoteText,
                            'author' => $quoteAuthor
                        ], 200);
            
                        // OPSI B: Jika ini Controller untuk Tampilan Web (Blade View)
                        // return view('dashboard.student', [
                        //     'quote' => $quoteText,
                        //     'author' => $quoteAuthor
                        // ]);
                    } 
                    
                    // Handle jika API sukses tapi datanya kosong array "[]"
                    return response()->json(['message' => 'No quotes found'], 404);
            
                } else {
                    // Handle error dari API (misal 401 Unauthorized, 404 Not Found dari sumber)
                    $quote = Quote::latest()->first();
                    return response()->json([
                        'quote' => $quote->quote,
                        'author' => $quote->author,
                        'date_fetched' => $quote->date,
                    ]);
                }
            
            } catch (\Exception $e) {
                // Handle error koneksi atau exception script
                $quote = Quote::latest()->first();
                return response()->json([
                    'quote' => $quote->quote,
                    'author' => $quote->author,
                    'date_fetched' => $quote->date,
                ]);
            }
            
        }

        return response()->json([
            'quote' => $quote->quote,
            'author' => $quote->author,
            'date_fetched' => $quote->date,
        ]);
    }
}
