<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('title');
        });

        // Sites that already hold content get the new titles and descriptions.
        // A description rewritten in the admin is left alone.
        foreach (require database_path('seeders/content/seo.php') as $slug => $seo) {
            DB::table('pages')->where('slug', $slug)->update(['seo_title' => $seo['seo_title']]);
            DB::table('pages')->where('slug', $slug)->where('meta_description', $seo['replaces'])
                ->update(['meta_description' => $seo['meta_description']]);
        }
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('seo_title');
        });
    }
};
