<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use App\Services\Notifier;
use App\Services\WalletService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $q = trim((string) request('q'));
        $users = User::query()->with(['cookProfile', 'courierProfile'])
            ->when($q !== '', fn ($q2) => $q2->where(fn ($q3) => $q3->where('name', 'like', "%$q%")->orWhere('mobile', 'like', '%'.normalize_mobile($q).'%')->orWhere('email', 'like', "%$q%")))
            ->when(request('role'), fn ($q2) => $q2->whereHas('roles', fn ($q3) => $q3->where('code', request('role'))))
            ->when(request('status'), fn ($q2) => $q2->where('status', request('status')))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.users', ['users' => $users]);
    }

    public function status(Request $request, User $user)
    {
        $data = $request->validate(['status' => ['required', 'in:active,suspended']]);
        $old = $user->status;
        $user->update(['status' => $data['status']]);
        AuditService::log('user.status', $user, ['status' => $old], ['status' => $data['status']]);
        Notifier::send($user, $data['status'] === 'suspended' ? 'حساب کاربری غیرفعال شد' : 'حساب کاربری فعال شد', $data['status'] === 'suspended' ? 'حساب شما توسط مدیریت غیرفعال شده است. برای پیگیری با پشتیبانی تماس بگیرید.' : 'حساب کاربری شما دوباره فعال شد.', null, 'shield-check');

        return back()->with('success', 'وضعیت کاربر به‌روزرسانی شد.');
    }

    public function adjustWallet(Request $request, User $user, WalletService $wallet)
    {
        $data = $request->validate([
            'direction' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'reason' => ['required', 'string', 'max:200'],
        ]);
        $amount = (int) en_digits((string) $data['amount']);

        try {
            $data['direction'] === 'credit'
                ? $wallet->credit($user, $amount, 'adjustment', $data['reason'], adminId: $request->user()->id)
                : $wallet->debit($user, $amount, 'adjustment', $data['reason'], adminId: $request->user()->id);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditService::log('wallet.adjust', $user, null, ['direction' => $data['direction'], 'amount' => $amount, 'reason' => $data['reason']]);
        Notifier::send($user, 'تغییر موجودی کیف پول', 'کیف پول شما '.($data['direction'] === 'credit' ? 'به مبلغ ' : 'به مبلغ ').fa_price($amount).($data['direction'] === 'credit' ? ' شارژ' : ' کاهش').' یافت. دلیل: '.$data['reason'], route('wallet.index'), 'wallet');

        return back()->with('success', 'کیف پول به‌روزرسانی شد.');
    }

    public function role(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', 'in:admin,courier'], 'action' => ['required', 'in:assign,remove']]);
        abort_if((int) $user->id === (int) $request->user()->id && $data['role'] === 'admin', 403, 'نمی‌توانید نقش مدیر را از خودتان بردارید.');

        $data['action'] === 'assign' ? $user->assignRole($data['role']) : $user->removeRole($data['role']);
        AuditService::log('user.role', $user, null, $data);

        return back()->with('success', 'نقش کاربر به‌روزرسانی شد.');
    }
}
