<?php

namespace Database\Seeders;

use App\Models\HelpArticle;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Initial content, taken from expersysone.com. It only fills what is missing,
 * so running it again never overwrites changes made in the back office.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->media();
        $this->settings();
        $this->pages();
        $this->helpArticles();
    }

    private function media(): void
    {
        foreach (File::files(database_path('seeders/media')) as $file) {
            $path = 'media/'.$file->getFilename();

            if (Storage::disk('public')->missing($path)) {
                Storage::disk('public')->put($path, $file->getContents());
            }
        }
    }

    private function settings(): void
    {
        $settings = [
            'logo' => 'media/logo.png',
            'tagline' => 'An Eco-System that drives your cinemas',
            'about' => 'Our team of professionals is backed by years of experience and deep exposure to the cinema industry. We believe in strong teamwork and openly sharing information with clients to keep them informed about industry trends and new technologies that enhance the cinematic experience.',
            'email' => 'sales@expersysone.com',
            'mail_sales' => 'sales@expersysone.com',
            'mail_support' => 'support@expersysone.com',
            'mail_others' => 'support@expersysone.com',
            'phone' => '+603 8066 4263',
            'address' => 'No 17, Jalan Puteri 7/15, Bandar Puteri, 47100 Puchong, Selangor, Malaysia.',
            'hours_week' => 'Monday To Friday: 9am To 8pm',
            'hours_weekend' => 'Weekend: 10am to 5pm',
            'map_url' => 'https://www.google.com/maps?q=17%2C%20Jalan%20Puteri%207%2F15%2C%20Bandar%20Puteri%2C%2047100%20Puchong%2C%20Selangor&output=embed',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function pages(): void
    {
        $seo = require database_path('seeders/content/seo.php');

        foreach (require database_path('seeders/content/pages.php') as $slug => $page) {
            Page::firstOrCreate(['slug' => $slug], array_merge($page, Arr::except($seo[$slug] ?? [], 'replaces')));
        }
    }

    private function helpArticles(): void
    {
        $bodies = json_decode(File::get(database_path('seeders/articles.json')), true);

        $articles = [
            'tms-system-requirements' => ['System Requirements', 'server', 'Hardware, software and network requirements to run Spotlight TMS.'],
            'tms-dashboard' => ['Dashboard', 'gauge', 'Read every screen tile, status icon and alert at a glance.'],
            'tms-playback-control' => ['Playback Control', 'play', 'Start, stop and supervise playback on each screen.'],
            'tms-scheduler' => ['Scheduler', 'calendar', 'Plan sessions in calendar, weekly and list views, and fix errors.'],
            'tms-playlist-builder' => ['Playlist Builder', 'list', 'Create, edit and manage Show Playlists (SPL).'],
            'tms-ingester' => ['Ingester', 'download', 'Ingest content and SPLs, then monitor the transfers.'],
            'tms-multiplex' => ['Multiplex', 'layers', 'Transfer content to several screens at once and follow the logs.'],
            'tms-library-manager' => ['Library Manager', 'database', 'Browse storage, content, playlists and KDMs across screens.'],
            'tms-kdm-manager' => ['KDM Manager', 'key', 'Upload KDM keys and check the KDM logs.'],
        ];

        $sort = 0;

        foreach ($articles as $slug => [$title, $icon, $summary]) {
            HelpArticle::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'icon' => $icon,
                'summary' => $summary,
                'body' => $bodies[$slug] ?? '',
                'sort' => ++$sort,
            ]);
        }
    }
}
