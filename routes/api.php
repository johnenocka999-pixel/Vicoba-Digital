<?php

use App\Helpers\ApiResponse;
use App\Http\Controllers\Api\AuthController;
use App\Http\Resources\AuditLogResource;
use App\Http\Resources\ContributionResource;
use App\Http\Resources\GroupResource;
use App\Http\Resources\LedgerResource;
use App\Http\Resources\LoanResource;
use App\Http\Resources\UserResource;
use App\Models\AuditLog;
use App\Models\Contribution;
use App\Models\Group;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\TransactionLedger;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:3,60');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/users', fn () => ApiResponse::paginated(User::with('roles', 'groups')->paginate(20), UserResource::class));
        Route::get('/users/{user}', fn (User $user) => new UserResource($user->load('roles', 'groups', 'contributions', 'loans')));

        Route::get('/groups', fn () => ApiResponse::paginated(Group::withCount('groupMembers')->paginate(20), GroupResource::class));
        Route::get('/groups/{group}', fn (Group $group) => new GroupResource($group->load('groupMembers.user', 'contributions')));

        Route::get('/contributions', fn () => ApiResponse::paginated(Contribution::with('user', 'group')->paginate(20), ContributionResource::class));
        Route::get('/contributions/{contribution}', fn (Contribution $contribution) => new ContributionResource($contribution->load('user', 'group')));

        Route::get('/loans', fn () => ApiResponse::paginated(Loan::with('user', 'group', 'repayments')->paginate(20), LoanResource::class));
        Route::get('/loans/{loan}', fn (Loan $loan) => new LoanResource($loan->load('user', 'group', 'repayments')));

        Route::get('/ledger', fn () => ApiResponse::paginated(TransactionLedger::with('user')->orderBy('id', 'desc')->paginate(20), LedgerResource::class));

        Route::get('/audit-logs', fn () => ApiResponse::paginated(AuditLog::with('user')->latest()->paginate(20), AuditLogResource::class));

        Route::get('/notifications', function () {
            $notifications = Notification::where('user_id', auth()->id())->latest()->paginate(20);

            return ApiResponse::success($notifications);
        });
    });
});
