<?php

use App\Models\Page;
use App\Support\DefaultLegalDocuments;
use App\Support\SiteData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        $defaultMetas = DefaultLegalDocuments::defaultMetaDescriptions();

        Page::query()->get()->each(static function (Page $page) use ($defaultMetas): void {
            $dirty = false;

            // Lengkapi meta_description ID & EN hanya jika masih kosong
            if (isset($defaultMetas[$page->slug])) {
                $currentMeta = is_array($page->meta_description) ? $page->meta_description : [];
                $metaId = trim((string) ($currentMeta['id'] ?? ''));
                $metaEn = trim((string) ($currentMeta['en'] ?? ''));

                if ($metaId === '' || $metaEn === '') {
                    $page->meta_description = [
                        'id' => $metaId !== '' ? $metaId : $defaultMetas[$page->slug]['id'],
                        'en' => $metaEn !== '' ? $metaEn : $defaultMetas[$page->slug]['en'],
                    ];
                    $dirty = true;
                }
            }

            // Isikan konten bawaan Kebijakan Privasi & Syarat Ketentuan hanya jika masih kosong
            if (in_array($page->slug, ['privacy', 'terms'], true)) {
                $currentContent = is_array($page->content) ? $page->content : [];
                $contentId = trim((string) ($currentContent['id'] ?? ''));
                $contentEn = trim((string) ($currentContent['en'] ?? ''));

                if ($contentId === '' || $contentEn === '') {
                    $defaultDoc = DefaultLegalDocuments::forSlug($page->slug);
                    if ($defaultDoc !== null) {
                        $page->content = [
                            'id' => $contentId !== '' ? $contentId : $defaultDoc['id'],
                            'en' => $contentEn !== '' ? $contentEn : $defaultDoc['en'],
                        ];
                        $dirty = true;
                    }
                }
            }

            if ($dirty) {
                $page->save();
            }
        });

        SiteData::clearCache();
    }

    public function down(): void
    {
        // Data pengisian awal tidak dihapus otomatis agar tidak menghilangkan suntingan admin.
    }
};
