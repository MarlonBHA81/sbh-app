<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enforce "a subject-bound award is only ever written once" in the
     * database (audit CB-8). Rows without a subject have NULL subject columns,
     * which never collide in a unique index, so capped unbound actions are
     * unaffected.
     *
     * Any duplicates already written by the old race are removed first
     * (keeping the earliest), and xp_total is rebuilt from the ledger so the
     * running totals match what remains.
     */
    public function up(): void
    {
        $duplicates = DB::table('xp_ledger')
            ->select('profile_id', 'action_key', 'subject_type', 'subject_id', DB::raw('MIN(id) as keep_id'))
            ->whereNotNull('subject_id')
            ->groupBy('profile_id', 'action_key', 'subject_type', 'subject_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            DB::table('xp_ledger')
                ->where('profile_id', $dup->profile_id)
                ->where('action_key', $dup->action_key)
                ->where('subject_type', $dup->subject_type)
                ->where('subject_id', $dup->subject_id)
                ->where('id', '!=', $dup->keep_id)
                ->delete();
        }

        if ($duplicates->isNotEmpty()) {
            foreach ($duplicates->pluck('profile_id')->unique() as $profileId) {
                DB::table('profiles')->where('id', $profileId)->update([
                    'xp_total' => (int) DB::table('xp_ledger')->where('profile_id', $profileId)->sum('points'),
                ]);
            }
        }

        Schema::table('xp_ledger', function (Blueprint $table) {
            $table->unique(['profile_id', 'action_key', 'subject_type', 'subject_id'], 'xp_ledger_subject_award_unique');
        });
    }

    public function down(): void
    {
        Schema::table('xp_ledger', function (Blueprint $table) {
            $table->dropUnique('xp_ledger_subject_award_unique');
        });
    }
};
