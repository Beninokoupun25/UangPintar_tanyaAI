<?php

namespace App\Http\Controllers;

use App\Models\ChatHistory;
use App\Services\ClaudeAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(private ClaudeAIService $ai) {}

    public function index()
    {
        $histories = Auth::user()->chatHistories()
            ->orderBy('created_at', 'asc')
            ->limit(50)
            ->get();

        return view('chat.index', compact('histories'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = Auth::user();
        $message = $request->input('message');

        ChatHistory::create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => $message,
        ]);

        $financialData = $this->buildFinancialData($user);

        $history = $user->chatHistories()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->reverse()
            ->map(fn($h) => ['role' => $h->role, 'message' => $h->message])
            ->toArray();

        $reply = $this->ai->chat($financialData, $history, $message);

        ChatHistory::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $reply,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['reply' => $reply]);
        }

        return back();
    }

    public function clear()
    {
        Auth::user()->chatHistories()->delete();

        return back()->with('success', 'Riwayat chat berhasil dihapus.');
    }

    private function buildFinancialData($user): array
    {
        $incomeMonth = $user->transactions()->income()->thisMonth()->sum('amount');
        $expenseMonth = $user->transactions()->expense()->thisMonth()->sum('amount');
        $incomeTotal = $user->transactions()->income()->sum('amount');
        $expenseTotal = $user->transactions()->expense()->sum('amount');

        $lastTx = $user->transactions()
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($t) => "{$t->date->format('d/m')} | " . ($t->type === 'income' ? 'Masuk' : 'Keluar') . " | {$t->category} | {$t->description} | Rp " . number_format($t->amount, 0, ',', '.'))
            ->join("\n");

        return [
            'nama_usaha' => $user->nama_usaha ?? $user->name,
            'jenis_usaha' => $user->jenis_usaha ?? '-',
            'bulan' => now()->translatedFormat('F Y'),
            'income_bulan' => number_format($incomeMonth, 0, ',', '.'),
            'expense_bulan' => number_format($expenseMonth, 0, ',', '.'),
            'profit_bulan' => number_format($incomeMonth - $expenseMonth, 0, ',', '.'),
            'income_total' => number_format($incomeTotal, 0, ',', '.'),
            'expense_total' => number_format($expenseTotal, 0, ',', '.'),
            'profit_total' => number_format($incomeTotal - $expenseTotal, 0, ',', '.'),
            'transaksi_terakhir' => $lastTx ?: 'Belum ada transaksi',
        ];
    }
}
