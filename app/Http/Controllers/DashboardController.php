<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $incomeMonth = $user->transactions()->income()->thisMonth()->sum('amount');
        $expenseMonth = $user->transactions()->expense()->thisMonth()->sum('amount');
        $profitMonth = $incomeMonth - $expenseMonth;

        $incomeTotal = $user->transactions()->income()->sum('amount');
        $expenseTotal = $user->transactions()->expense()->sum('amount');
        $profitTotal = $incomeTotal - $expenseTotal;

        $recentTransactions = $user->transactions()
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $chartData = $this->getChartData($user->id);

        $categoryExpense = $user->transactions()
            ->expense()
            ->thisMonth()
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('dashboard.index', compact(
            'incomeMonth',
            'expenseMonth',
            'profitMonth',
            'incomeTotal',
            'expenseTotal',
            'profitTotal',
            'recentTransactions',
            'chartData',
            'categoryExpense'
        ));
    }

    private function getChartData(int $userId)
    {
        $months = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $income = Transaction::where('user_id', $userId)
                ->where('type', 'income')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');
            $expense = Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('amount');

            $months->push([
                'label' => $date->translatedFormat('M Y'),
                'income' => (float) $income,
                'expense' => (float) $expense,
            ]);
        }

        return $months;
    }
}
